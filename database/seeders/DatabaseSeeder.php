<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@kasir.com',
            'role' => '1',
            'status' => 1,
            'hp' => '0812345678901',
            'password' => 'P@55word',
        ]);

        User::create([
            'nama' => 'Kasir Satu',
            'email' => 'kasir@kasir.com',
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => 'P@55word',
        ]);
        User::create([
    'nama' => 'Super Admin',
    'email' => 'superadmin@gmail.com',
    'role' => '2',
    'status' => 1,
    'password' => Hash::make('rahasia123'),
]);

        $makanan = Kategori::create(['nama_kategori' => 'Makanan']);
        $minuman = Kategori::create(['nama_kategori' => 'Minuman']);
        $snack   = Kategori::create(['nama_kategori' => 'Snack']);

        $s1 = Supplier::create(['nama_supplier' => 'CV Sumber Rejeki', 'telepon' => '021555111', 'alamat' => 'Jakarta']);
        $s2 = Supplier::create(['nama_supplier' => 'UD Maju Jaya', 'telepon' => '021555222', 'alamat' => 'Depok']);

        $data = [
            ['PRD001', 'Mie Instan Goreng', $makanan->id, $s1->id, 2500, 3500, 100],
            ['PRD002', 'Nasi Bungkus', $makanan->id, $s2->id, 8000, 12000, 30],
            ['PRD003', 'Air Mineral 600ml', $minuman->id, $s1->id, 2000, 3000, 80],
            ['PRD004', 'Teh Botol', $minuman->id, $s1->id, 3000, 5000, 4],
            ['PRD005', 'Keripik Singkong', $snack->id, $s2->id, 5000, 8000, 25],
        ];

        foreach ($data as [$kode, $nama, $kat, $sup, $beli, $jual, $stok]) {
            Produk::create([
                'kode' => $kode, 'nama_produk' => $nama, 'kategori_id' => $kat,
                'supplier_id' => $sup, 'harga_beli' => $beli, 'harga_jual' => $jual,
                'stok' => $stok, 'stok_minimal' => 5,
            ]);
        }
    }
}
