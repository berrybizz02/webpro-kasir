<?php

namespace App\Services;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    public function nomor(Transaksi $trx): string
    {
        return 'INV-' . $trx->kode_transaksi;
    }

    /** Membuat PDF invoice, menyimpannya di storage/app/public/invoice, dan mengembalikan path file. */
    public function generate(Transaksi $trx): string
    {
        $trx->loadMissing(['user', 'detail']);

        $pdf = Pdf::loadView('backend.invoice.pdf', [
            'trx' => $trx,
            'noInvoice' => $this->nomor($trx),
            'toko' => config('whatsapp.toko'),
        ])->setPaper('a5');

        $rel = 'invoice/' . $this->nomor($trx) . '.pdf';
        Storage::disk('public')->put($rel, $pdf->output());
        $trx->update(['invoice_path' => $rel]);

        return Storage::disk('public')->path($rel);
    }

    /** Pakai file yang sudah ada; buat otomatis jika belum ada. */
    public function pastikan(Transaksi $trx): string
    {
        if ($trx->invoice_path && Storage::disk('public')->exists($trx->invoice_path)) {
            return Storage::disk('public')->path($trx->invoice_path);
        }

        return $this->generate($trx);
    }
}
