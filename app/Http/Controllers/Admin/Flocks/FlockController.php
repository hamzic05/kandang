<?php

namespace App\Http\Controllers\Admin\Flocks;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFlockRequest;
use App\Http\Requests\UpdateFlockRequest;
use App\Models\Flock;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FlockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $flocks = Flock::query()
            ->withCount(['chickens', 'activeChickens'])
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        return view('admin.flocks.index', [
            'flocks' => $flocks,
            'ringkasan' => [
                'jumlah' => $flocks->count(),
                'populasi' => $flocks->sum('initial_population'),
                'terdaftar' => $flocks->sum('chickens_count'),
                'aktif' => $flocks->sum('active_chickens_count'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.flocks.create', [
            'flock' => new Flock(['start_date' => now()]),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFlockRequest $request): RedirectResponse
    {
        $flock = Flock::create($request->validated());

        return to_route('admin.flocks.index')
            ->with('status', "Kelompok {$flock->code} berhasil ditambahkan.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Flock $flock): View
    {
        $flock->loadCount(['chickens', 'activeChickens']);

        $chickens = $flock->chickens()
            ->leftJoin('house_zones', 'house_zones.id', '=', 'chickens.current_zone_id')
            ->select('chickens.*', 'house_zones.code as zone_code')
            ->orderBy('chickens.tag_code')
            ->paginate(20);

        return view('admin.flocks.show', [
            'flock' => $flock,
            'chickens' => $chickens,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Flock $flock): View
    {
        return view('admin.flocks.edit', ['flock' => $flock]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFlockRequest $request, Flock $flock): RedirectResponse
    {
        $flock->update($request->validated());

        return to_route('admin.flocks.index')
            ->with('status', "Kelompok {$flock->code} berhasil diperbarui.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flock $flock): RedirectResponse
    {
        if ($flock->chickens()->exists()) {
            return to_route('admin.flocks.index')
                ->with('error', "Kelompok {$flock->code} sudah memiliki ayam dan tidak bisa dihapus.");
        }

        $flock->delete();

        return to_route('admin.flocks.index')
            ->with('status', "Kelompok {$flock->code} dihapus.");
    }
}