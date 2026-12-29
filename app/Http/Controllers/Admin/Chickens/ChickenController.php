<?php

namespace App\Http\Controllers\Admin\Chickens;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChickenRequest;
use App\Http\Requests\UpdateChickenRequest;
use App\Models\Chicken;
use App\Models\Flock;
use App\Models\Houses;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChickenController extends Controller
{
    public function index(Request $request): View
    {
        $chickens = Chicken::query()
            ->with(['flock', 'zone.houses'])
            ->when($request->input('q'), fn ($q, $v) => $q->where('tag_code', 'like', "%{$v}%"))
            ->when($request->input('house_id'), fn ($q, $v) => $q->whereHas('zone', fn ($z) => $z->where('house_id', $v)))
            ->when($request->input('flock_id'), fn ($q, $v) => $q->where('flock_id', $v))
            ->when($request->input('status'), fn ($q, $v) => $q->where('status', $v))
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        // Menghitung kuota, kamar terisi, dan kamar kosong.
        $houses = Houses::query()
            ->withCount([
                'zonechicken as kuota' => fn ($q) => $q->where('status', 1),

                'zonechicken as terisi_count' => fn ($q) => $q->where('status', 1)
                    ->whereHas('chickens', fn ($c) => $c->where('status', 'aktif')),
            ])
            ->orderBy('code')
            ->get();

        $houses->each(function ($house) {
            $house->kosong = max(0, $house->kuota - $house->terisi_count);

            $house->persen = $house->kuota > 0
                ? round(($house->terisi_count / $house->kuota) * 100)
                : 0;
        });

        $total = Chicken::count();
        $aktif = Chicken::where('status', 'aktif')->count();

        return view('admin.chickens.index', [
            'chickens' => $chickens,
            'houses' => $houses,
            'flocks' => Flock::orderBy('code')->get(['id', 'code']),
            'ringkasan' => [
                'total' => $total,
                'aktif' => $aktif,
                'keluar' => $total - $aktif,
                'kosong' => $houses->sum('kosong'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.chickens.create', [
            'flocks' => Flock::withCount('chickens')->orderBy('code')->get(),
            'houses' => Houses::with('freeZones')
                ->withCount(['zonechicken' => fn ($q) => $q->where('status', 1)])
                ->orderBy('code')
                ->get(),
        ]);
    }

    public function store(StoreChickenRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $jumlah = (int) $data['jumlah'];

        $flock = Flock::findOrFail($data['flock_id']);
        $house = Houses::with('freeZones')->findOrFail($data['house_id']);

        if ($house->freeZones->count() < $jumlah) {
            return back()->withInput()->withErrors([
                'jumlah' => "Kamar kosong di {$house->name} hanya {$house->freeZones->count()}.",
            ]);
        }

        $sisa = $flock->initial_population - $flock->chickens()->count();

        if ($jumlah > $sisa) {
            return back()->withInput()->withErrors([
                'jumlah' => "Kelompok {$flock->code} hanya punya sisa {$sisa} ekor yang belum didaftarkan.",
            ]);
        }

        DB::transaction(function () use ($data, $flock, $house, $jumlah) {
            $urut = $flock->chickens()->count();

            foreach ($house->freeZones->take($jumlah) as $kamar) {
                $urut++;

                Chicken::create([
                    'tag_code' => $flock->code . '-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT),
                    'flock_id' => $flock->id,
                    'current_zone_id' => $kamar->id,
                    'birth_date' => $data['birth_date'] ?? null,
                    'arrival_date' => $data['arrival_date'],
                    'status' => 'aktif',
                    'notes' => $data['notes'] ?? null,
                ]);
            }
        });

        return to_route('admin.chickens.index', ['house_id' => $house->id])
            ->with('status', "{$jumlah} ekor ayam berhasil didaftarkan ke {$house->name}.");
    }

    public function edit(Chicken $chicken): View
{
    return view('admin.chickens.edit', [
        'chicken' => $chicken->load(['flock', 'zone.houses']),
        'houses' => Houses::with('freeZones')->orderBy('code')->get(),
    ]);
}
    public function update(UpdateChickenRequest $request, Chicken $chicken): RedirectResponse
    {
        $data = $request->validated();

        if ($data['status'] === 'aktif') {
            $data['exit_date'] = null;
        }

        $chicken->update($data);

        return to_route('admin.chickens.index')
            ->with('status', "Ayam {$chicken->tag_code} berhasil diperbarui.");
    }
}
