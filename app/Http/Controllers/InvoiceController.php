<?php

namespace App\Http\Controllers;

use App\Models\RiwayatWa;
use App\Models\Transaksi;
use App\Services\InvoiceService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /** Tampilkan PDF invoice di browser (admin & kasir). */
    public function lihat(string $id, InvoiceService $invoice)
    {
        $trx = Transaksi::findOrFail($id);
        $path = $invoice->pastikan($trx);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $invoice->nomor($trx) . '.pdf"',
        ]);
    }

    public function unduh(string $id, InvoiceService $invoice)
    {
        $trx = Transaksi::findOrFail($id);

        return response()->download($invoice->pastikan($trx), $invoice->nomor($trx) . '.pdf');
    }

    /** Kirim invoice ke WhatsApp pelanggan dan simpan riwayatnya. */
    public function kirim(Request $request, string $id, WhatsAppService $wa)
    {
        $data = $request->validate([
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'nama_pelanggan' => 'nullable|max:100',
        ]);

        $trx = Transaksi::findOrFail($id);
        $trx->update([
            'no_hp' => $data['no_hp'],
            'nama_pelanggan' => $data['nama_pelanggan'] ?: $trx->nama_pelanggan,
        ]);

        $kembali = redirect()->route('backend.transaksi.show', $id);

        try {
            $log = $wa->kirimInvoice($trx->fresh(), $data['no_hp'], auth()->id());
        } catch (\Throwable $e) {
            report($e);

            return $kembali->with('error', 'Gagal membuat/mengirim invoice: ' . $e->getMessage());
        }

        if ($log->status === 'manual') {
            return $kembali->with('wa_link', $log->respons)
                ->with('success', 'Link WhatsApp siap. Klik "Buka WhatsApp", lalu lampirkan file invoice PDF.');
        }

        return $log->status === 'terkirim'
            ? $kembali->with('success', 'Invoice dikirim ke WhatsApp pelanggan (' . $log->respons . ')')
            : $kembali->with('error', 'Gagal mengirim: ' . $log->respons);
    }

    /** Riwayat seluruh pengiriman invoice. */
    public function riwayat()
    {
        return view('backend.invoice.riwayat', [
            'judul' => 'Riwayat Kirim Invoice WhatsApp',
            'index' => RiwayatWa::with('user')->orderBy('created_at', 'desc')->get(),
        ]);
    }
}
