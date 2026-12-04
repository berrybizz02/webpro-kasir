<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('backend.kategori.index', [
            'judul' => 'Kategori',
            'index' => Kategori::withCount('produk')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function create()
    {
        return view('backend.kategori.form', ['judul' => 'Tambah Kategori', 'item' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori',
        ]);

        Kategori::create($data);

        return redirect()->route('backend.kategori.index')->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        return redirect()->route('backend.kategori.index');
    }

    public function edit(string $id)
    {
        return view('backend.kategori.form', [
            'judul' => 'Ubah Kategori',
            'item' => Kategori::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori,nama_kategori,' . $id,
        ]);

        Kategori::findOrFail($id)->update($data);

        return redirect()->route('backend.kategori.index')->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::withCount('produk')->findOrFail($id);

        if ($kategori->produk_count > 0) {
            return redirect()->route('backend.kategori.index')
                ->with('error', 'Kategori masih dipakai oleh produk, tidak bisa dihapus');
        }

        $kategori->delete();

        return redirect()->route('backend.kategori.index')->with('success', 'Data berhasil dihapus');
    }
}
