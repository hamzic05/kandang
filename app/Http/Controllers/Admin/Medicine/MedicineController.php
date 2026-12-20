<?php

namespace App\Http\Controllers\Admin\Medicine;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Validator;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));
        $category = $request->query('category', 'all');

        $medicines = Medicine::query()
            // Search
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'LIKE', "%{$search}%")
                        ->orWhere('name', 'LIKE', "%{$search}%")
                        ->orWhere('brand', 'LIKE', "%{$search}%")
                        ->orWhere('type', 'LIKE', "%{$search}%");
                });
            })
            ->when($category !== 'all', function ($query) use ($category) {
                $query->where('type', $category);
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Medicine::query()->distinct()->orderBy('type')->pluck('type');

        return view('admin.medicine.medicine', compact('medicines', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.medicine.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    dd($request->hasFile('image'));
        // code, name, type, form, brand, stock, is_active, description
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:medicines,code',
            'name' => 'required|string|max:100',
            'type' => 'required|in:medicine,vitamine,vaccine,supplement',
            'form' => 'required|in:powder,liquid,tablet,injection',
            'brand' => 'nullable|max:100',
            'stock_unit' => 'required|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicine', 'public');
        }

        Medicine::create($data);

        return redirect()->route('admin.medicine.index')->with('success', 'Data obat berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        $data = $medicine->only(['code', 'name', 'brand', 'type', 'stock_unit', 'description']);
        return view('admin.medicine.showv2', compact('medicine', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        return view('admin.medicine.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $medicine = Medicine::findOrFail($id);

        $validate = $request->validate([
            'code' => 'required|string|max:30|unique:medicines,code,' . $medicine->id,
            'name' => 'required|string|max:100',
            'type' => 'required|in:medicine,vitamine,vaccine,supplement',
            'form' => 'required|in:powder,liquid,tablet,injection',
            'brand' => 'nullable|max:100',
            'stock_unit' => 'required|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
                Storage::disk('public')->delete($medicine->image);
            }

            $validate['image'] = $request->file('image')->store('medicine', 'public');
        }

        $medicine->update($validate);

        return redirect()->route('admin.medicine.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $medicine = Medicine::findOrFail($id);

        if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
            Storage::disk('public')->delete($medicine->image);
        }

        $medicine->delete();

        return redirect()->route('admin.medicine.index')->with('success', 'Berhasil hapus data');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer|distinct|exists:medicines,id'
        ]);

        $medicines = Medicine::whereIn('id', $validated['ids'])->get();

        foreach ($medicines as $medicine) {
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
                Storage::disk('public')->delete($medicine->image);
            }
            $medicine->delete();
        }


        return redirect()->route('admin.medicine.index')->with('success', 'Berhasil hapus semua data');
    }
}
