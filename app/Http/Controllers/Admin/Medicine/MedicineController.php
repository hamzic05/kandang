<?php

namespace App\Http\Controllers\Admin\Medicine;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.medicine.medicine');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.medicine.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // code, name, type, form, brand, stock, is_active, description
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:medicines,code',
            'name' => 'required|string|max:100',
            'type' => 'required|in:medicine,vitamine,vaccine, supplement',
            'brand' => 'nullable|max:100',
            'stock' => 'required|integer|min:0',
            'stock_unit' => 'required|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
            'image' => 'nullable|mimes:png,jpg,jpeg|max:2048'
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
    public function show(string $id)
    {
        return view('admin.medicine.showv2');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.medicine.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
