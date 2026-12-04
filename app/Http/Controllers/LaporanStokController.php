<?php

namespace App\Http\Controllers;

use App\Exports\StokExport;
use App\Models\Produk;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class LaporanStokController extends Controller
{
    public function index(Request $request)
    {
        return view('backend.laporan.stok', $this->kumpul($request, true));
    }

    public function pdf(Request $request)
    {
        $data = $this->kumpul($request);

        return Pdf::loadView('backend.laporan.stok_pdf', $data)
            ->setPaper('a4', 'landscape')
            ->download('laporan-stok-' . now()->format('Ymd-His') . '.pdf');
    }

    public function excel(Request $request)
    {
        $data = $this->kumpul($request);

        return Excel::download(new StokExport($data), 'laporan-stok-' . now()->format('Ymd-His') . '.xlsx');
    }

    private function kumpul(Request $request, bool $paginate = false): array
    {
        $filter = $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date',
        ]);

        $dari = $filter['dari'] ?? null;
        $sampai = $filter['sampai'] ?? null;

        if ($dari && $sampai && Carbon::parse($sampai)->lt(Carbon::parse($dari))) {
            throw ValidationException::withMessages([
                'sampai' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
            ]);
        }

        $produk = Produk::with('kategori')->orderBy('nama_produk')->get();
        $hampirHabis = $produk
            ->filter(fn ($item) => $item->stok <= $item->stok_minimal)
            ->sortBy('stok')
            ->values();
        $stokTerbanyak = $produk
            ->sortByDesc('stok')
            ->take(10)
            ->values();

        $riwayatQuery = StockMovement::query()
            ->when($dari, fn ($query) => $query->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn ($query) => $query->whereDate('created_at', '<=', $sampai))
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        return [
            'judul' => 'Laporan Stok Barang',
            'dari' => $dari,
            'sampai' => $sampai,
            'produk' => $produk,
            'hampirHabis' => $hampirHabis,
            'stokTerbanyak' => $stokTerbanyak,
            'riwayat' => $paginate ? $riwayatQuery->paginate(25)->withQueryString() : $riwayatQuery->get(),
            'totalProduk' => $produk->count(),
            'totalStok' => $produk->sum('stok'),
            'jumlahHampirHabis' => $hampirHabis->count(),
        ];
    }
}
