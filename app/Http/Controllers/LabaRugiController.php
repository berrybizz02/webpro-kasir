<?php

namespace App\Http\Controllers;

use App\Services\LaporanHitung;
use App\Services\LaporanService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Laba rugi: total modal barang terjual, total pendapatan, estimasi keuntungan,
 * dan rekap keuntungan per periode (harian / bulanan / tahunan).
 */
class LabaRugiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'grup' => 'nullable|in:harian,bulanan,tahunan',
        ]);

        $dari = Carbon::parse($request->input('dari', now()->startOfMonth()->toDateString()))->startOfDay();
        $sampai = Carbon::parse($request->input('sampai', today()->toDateString()))->endOfDay();
        $grup = $request->input('grup', 'harian');

        [$format, $step] = match ($grup) {
            'bulanan' => ['Y-m', 'month'],
            'tahunan' => ['Y', 'year'],
            default => ['Y-m-d', 'day'],
        };

        // daftar periode agar periode tanpa penjualan tetap tampil (nol)
        $keys = [];
        $cur = $dari->copy();
        if ($grup === 'bulanan') {
            $cur = $cur->startOfMonth();
        } elseif ($grup === 'tahunan') {
            $cur = $cur->startOfYear();
        }
        $guard = 0;
        while ($cur->lte($sampai) && $guard++ < 800) {
            $keys[] = $cur->format($format);
            $step === 'month' ? $cur->addMonthNoOverflow() : ($step === 'year' ? $cur->addYear() : $cur->addDay());
        }

        $rows = app(LaporanService::class)->rows($dari, $sampai);

        return view('backend.laporan.labarugi', [
            'judul' => 'Laporan Laba Rugi',
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
            'grup' => $grup,
            'total' => LaporanHitung::ringkasan($rows),
            'seri' => LaporanHitung::seri($rows, $format, $keys),
        ]);
    }
}
