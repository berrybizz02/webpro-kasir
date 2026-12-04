<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private array $rules = [
        'nama_supplier' => 'required|max:255',
        'telepon' => 'nullable|max:15',
        'alamat' => 'nullable',
    ];

    public function index()
    {
        return view('backend.supplier.index', [
            'judul' => 'Supplier',
            'index' => Supplier::withCount('produk')->orderBy('nama_supplier')->get(),
        ]);
    }

    public function create()
    {
        return view('backend.supplier.form', ['judul' => 'Tambah Supplier', 'item' => null]);
    }

    public function store(Request $request)
    {
        Supplier::create($request->validate($this->rules));

        return redirect()->route('backend.supplier.index')->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        return redirect()->route('backend.supplier.index');
    }

    public function edit(string $id)
    {
        return view('backend.supplier.form', [
            'judul' => 'Ubah Supplier',
            'item' => Supplier::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id)
    {
        Supplier::findOrFail($id)->update($request->validate($this->rules));

        return redirect()->route('backend.supplier.index')->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        // produk.supplier_id di-set NULL otomatis (nullOnDelete)
        Supplier::findOrFail($id)->delete();

        return redirect()->route('backend.supplier.index')->with('success', 'Data berhasil dihapus');
    }
}
