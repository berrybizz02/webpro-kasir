<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Produk;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index()
    {
        return view('backend.stok.index', [
            'judul' => 'Manajemen Stok',
            'totalStok' => Produk::sum('stok'),
            'produkTersedia' => Produk::where('stok', '>', 0)->count(),
            'stokMenipis' => Produk::with('kategori')
                ->whereColumn('stok', '<=', 'stok_minimal')
                ->orderBy('stok')
                ->get(),
            'produk' => Produk::with('kategori')->orderBy('nama_produk')->get(),
            'riwayat' => StockMovement::orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(25),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jenis' => 'required|in:masuk,keluar',
            'qty' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $produk = DB::transaction(function () use ($data) {
            $produk = Produk::lockForUpdate()->findOrFail($data['produk_id']);
            $stokSebelum = $produk->stok;

            if ($data['jenis'] === 'keluar' && $data['qty'] > $stokSebelum) {
                throw ValidationException::withMessages([
                    'qty' => "Jumlah keluar melebihi stok tersedia ({$stokSebelum}).",
                ]);
            }

            $stokSesudah = $data['jenis'] === 'masuk'
                ? $stokSebelum + $data['qty']
                : $stokSebelum - $data['qty'];

            $produk->update(['stok' => $stokSesudah]);

            StockMovement::record(
                $produk,
                $data['jenis'],
                $data['qty'],
                $stokSebelum,
                $stokSesudah,
                'manual',
                $data['catatan'] ?? null,
                null,
                auth()->id()
            );

            return $produk;
        });

        ActivityLog::catat('ubah_stok', "Stok {$produk->nama_produk}: {$data['jenis']} {$data['qty']}" . (! empty($data['catatan']) ? " ({$data['catatan']})" : ''));

        return redirect()->route('backend.stok.index')->with('success', 'Perubahan stok berhasil dicatat');
    }
}