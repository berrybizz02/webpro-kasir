<?php

return [
    // 'manual' = buka link wa.me (gratis, file PDF dilampirkan sendiri)
    // 'fonnte' = kirim otomatis lewat API Fonnte (butuh token)
    'driver' => env('WA_DRIVER', 'manual'),

    'token' => env('WA_TOKEN'),
    'endpoint' => env('WA_ENDPOINT', 'https://api.fonnte.com/send'),

    // true = lampirkan file PDF (butuh paket Fonnte yang mendukung upload file)
    // false = kirim ringkasan invoice berupa teks saja
    'kirim_file' => env('WA_KIRIM_FILE', true),

    // true = kirim otomatis begitu transaksi selesai (jika nomor HP pelanggan diisi)
    'auto_kirim' => env('WA_AUTO_KIRIM', false),

    // identitas toko pada invoice
    'toko' => [
        'nama' => env('TOKO_NAMA', 'Kasir UMKM'),
        'alamat' => env('TOKO_ALAMAT', ''),
        'telp' => env('TOKO_TELP', ''),
    ],
];
