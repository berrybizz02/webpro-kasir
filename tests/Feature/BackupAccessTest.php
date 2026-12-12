<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class BackupAccessTest extends TestCase
{
    public function test_super_admin_sees_only_super_admin_menu_links_and_restore_tools(): void
    {
        $superAdmin = new User([
            'nama' => 'Super Admin',
            'email' => 'superadmin@example.test',
            'role' => 2,
            'status' => 1,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('backend.backup'))
            ->assertOk()
            ->assertSee('Kelola Pengguna')
            ->assertSee('Activity Log')
            ->assertSee('Backup Data')
            ->assertSee('Pulihkan Backup')
            ->assertDontSee('Beranda')
            ->assertDontSee('Produk &amp; Stok')
            ->assertDontSee('Laporan Penjualan');
    }

    public function test_admin_cannot_open_super_admin_backup_page(): void
    {
        $admin = new User([
            'nama' => 'Admin',
            'email' => 'admin@example.test',
            'role' => 1,
            'status' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('backend.backup'))
            ->assertRedirect(route('backend.beranda'));
    }
}
