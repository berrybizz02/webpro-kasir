<?php

namespace App\Services;

use App\Models\RiwayatWa;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    /** 0812xxx / +62812xxx / 812xxx  ->  62812xxx */
    public function normalisasi(string $no): string
    {
        $no = preg_replace('/\D+/', '', $no);

        if (str_starts_with($no, '0')) {
            $no = '62' . substr($no, 1);
        } elseif (str_starts_with($no, '8')) {
            $no = '62' . $no;
        }

        return $no;
    }

    public function pesan(Transaksi $trx, string $noInvoice): string
    {
        $toko = config('whatsapp.toko.nama');
        $nama = $trx->nama_pelanggan ? ' ' . $trx->nama_pelanggan : '';

        return "Halo{$nama}, terima kasih telah berbelanja di {$toko}.\n"
            . "Invoice: {$noInvoice}\n"
            . 'Tanggal: ' . $trx->created_at->format('d/m/Y H:i') . "\n"
            . 'Total: Rp ' . number_format($trx->total, 0, ',', '.') . "\n"
            . 'Metode: ' . config('kasir.metode_bayar.' . $trx->metode_bayar, $trx->metode_bayar) . "\n"
            . 'Bayar: Rp ' . number_format($trx->bayar, 0, ',', '.') . "\n"
            . 'Kembalian: Rp ' . number_format($trx->kembalian, 0, ',', '.') . "\n\n"
            . 'Invoice PDF terlampir. Terima kasih!';
    }

    /** Kirim (atau siapkan link) invoice dan SELALU simpan riwayatnya. */
    public function kirimInvoice(Transaksi $trx, string $noHp, ?int $userId = null): RiwayatWa
    {
        $invoice = app(InvoiceService::class);
        $path = $invoice->pastikan($trx);
        $noInvoice = $invoice->nomor($trx);
        $tujuan = $this->normalisasi($noHp);
        $pesan = $this->pesan($trx, $noInvoice);
        $driver = config('whatsapp.driver', 'manual');

        $data = [
            'transaksi_id' => $trx->id,
            'user_id' => $userId,
            'no_invoice' => $noInvoice,
            'nama_pelanggan' => $trx->nama_pelanggan,
            'no_tujuan' => $tujuan,
            'driver' => $driver,
            'pesan' => $pesan,
        ];

        if ($driver !== 'fonnte') {
            // mode manual: hanya menyiapkan link wa.me (file PDF dilampirkan sendiri oleh pengguna)
            return RiwayatWa::create($data + [
                'status' => 'manual',
                'respons' => 'https://wa.me/' . $tujuan . '?text=' . rawurlencode($pesan),
            ]);
        }

        $token = config('whatsapp.token');
        if (!$token) {
            return RiwayatWa::create($data + ['status' => 'gagal', 'respons' => 'WA_TOKEN belum diisi di file .env']);
        }

        try {
            $req = Http::withHeaders(['Authorization' => $token])->timeout(30);

            if (config('whatsapp.kirim_file')) {
                $req = $req->attach('file', file_get_contents($path), $noInvoice . '.pdf');
            }

            $res = $req->post(config('whatsapp.endpoint'), [
                'target' => $tujuan,
                'message' => $pesan,
                'countryCode' => '62',
            ]);

            $ok = $res->successful() && ($res->json('status') === true);
            $respons = $ok ? (string) $res->json('detail', 'terkirim') : (string) ($res->json('reason') ?? $res->body());

            return RiwayatWa::create($data + [
                'status' => $ok ? 'terkirim' : 'gagal',
                'respons' => mb_substr($respons, 0, 500),
            ]);
        } catch (\Throwable $e) {
            return RiwayatWa::create($data + ['status' => 'gagal', 'respons' => mb_substr($e->getMessage(), 0, 500)]);
        }
    }
}
