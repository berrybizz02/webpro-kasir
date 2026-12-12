<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProdukController extends Controller
{
    private function rules(?string $id = null): array
    {
        return [
            'kode' => 'required|max:50|unique:produk,kode'.($id ? ','.$id : ''),
            'nama_produk' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'kategori_id' => 'required|exists:kategori,id',
            'supplier_id' => 'nullable|exists:supplier,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        return view('backend.produk.index', [
            'judul' => 'Data Produk',
            'index' => Produk::with(['kategori', 'supplier'])->orderBy('updated_at', 'desc')->get(),
        ]);
    }

    public function create()
    {
        return view('backend.produk.form', [
            'judul' => 'Tambah Produk',
            'item' => null,
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
            'supplier' => Supplier::orderBy('nama_supplier')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['image']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produk', 'public');
            if ($imagePath === false) {
                throw new RuntimeException('Gagal menyimpan gambar produk.');
            }
            $data['image_path'] = $imagePath;
        }

        try {
            $produk = DB::transaction(function () use ($data) {
                $produk = Produk::create($data);

                if ($produk->stok > 0) {
                    StockMovement::record(
                        $produk,
                        'masuk',
                        $produk->stok,
                        0,
                        $produk->stok,
                        'stok_awal',
                        'Stok awal saat produk ditambahkan',
                        null,
                        auth()->id()
                    );
                }

                return $produk;
            });
        } catch (\Throwable $exception) {
            if (isset($data['image_path'])) {
                Storage::disk('public')->delete($data['image_path']);
            }

            throw $exception;
        }

        ActivityLog::catat('tambah_produk', "Menambah produk {$produk->nama_produk} (kode {$produk->kode}), stok awal {$produk->stok}");

        return redirect()->route('backend.produk.index')->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        return redirect()->route('backend.produk.index');
    }

    public function edit(string $id)
    {
        return view('backend.produk.form', [
            'judul' => 'Ubah Produk',
            'item' => Produk::findOrFail($id),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
            'supplier' => Supplier::orderBy('nama_supplier')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate($this->rules($id));
        unset($data['image']);

        $perubahan = [];
        $gambarLama = null;
        $gambarBaru = null;

        try {
            $produk = DB::transaction(function () use ($request, &$data, $id, &$perubahan, &$gambarLama, &$gambarBaru) {
                $produk = Produk::lockForUpdate()->findOrFail($id);
                $stokSebelum = (int) $produk->stok;
                $lama = $produk->only(array_keys($data));

                if ($request->hasFile('image')) {
                    $gambarLama = $produk->image_path;
                    $gambarBaru = $request->file('image')->store('produk', 'public');
                    if ($gambarBaru === false) {
                        throw new RuntimeException('Gagal menyimpan gambar produk.');
                    }
                    $data['image_path'] = $gambarBaru;
                }

                $produk->update($data);

                foreach ($produk->getChanges() as $kolom => $nilai) {
                    if ($kolom !== 'updated_at') {
                        $perubahan[] = "{$kolom}: ".($lama[$kolom] ?? '-')." → {$nilai}";
                    }
                }
                $stokSesudah = (int) $data['stok'];

                if ($stokSebelum !== $stokSesudah) {
                    $jenis = $stokSesudah > $stokSebelum ? 'masuk' : 'keluar';
                    StockMovement::record(
                        $produk,
                        $jenis,
                        abs($stokSesudah - $stokSebelum),
                        $stokSebelum,
                        $stokSesudah,
                        'penyesuaian',
                        'Penyesuaian stok melalui data produk',
                        null,
                        auth()->id()
                    );
                }

                return $produk;
            });
        } catch (\Throwable $exception) {
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            throw $exception;
        }

        if ($gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        ActivityLog::catat(
            'ubah_produk',
            "Mengubah produk {$produk->nama_produk}".($perubahan ? ' ('.implode('; ', $perubahan).')' : ' (tanpa perubahan data)')
        );

        return redirect()->route('backend.produk.index')->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        if (DetailTransaksi::where('produk_id', $id)->exists()) {
            return redirect()->route('backend.produk.index')
                ->with('error', 'Produk sudah pernah dipakai di transaksi, tidak bisa dihapus');
        }

        $produk->delete();

        if ($produk->image_path) {
            Storage::disk('public')->delete($produk->image_path);
        }

        ActivityLog::catat('hapus_produk', "Menghapus produk {$produk->nama_produk} (kode {$produk->kode})");

        return redirect()->route('backend.produk.index')->with('success', 'Data berhasil dihapus');
    }
}
