<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_the_view_for_the_users_role(): void
    {
        $roles = [
            'Admin' => 'Dashboard Admin',
            'Staff Inbound' => 'Ringkasan Inbound',
            'Staff Inventory Control' => 'Dashboard Staff Inventory Control',
            'Staff Outbound' => 'Dashboard Staff Outbound',
            'Warehouse Manager' => 'Dashboard Warehouse Manager',
        ];

        foreach ($roles as $roleName => $title) {
            $role = Role::create(['role_name' => $roleName]);
            $user = User::factory()->create(['role_id' => $role->role_id]);

            $this->actingAs($user)
                ->get('/dashboard')
                ->assertOk()
                ->assertSee($title);
        }
    }

    public function test_a_new_user_with_the_same_role_receives_the_same_dashboard(): void
    {
        $role = Role::create(['role_name' => 'Staff Inbound']);

        $firstUser = User::factory()->create(['role_id' => $role->role_id]);
        $this->actingAs($firstUser)
            ->get('/dashboard')
            ->assertSee('Ringkasan Inbound');

        $firstUser->delete();

        $secondUser = User::factory()->create(['role_id' => $role->role_id]);
        $this->actingAs($secondUser)
            ->get('/dashboard')
            ->assertSee('Ringkasan Inbound');
    }

    public function test_inbound_dashboard_renders_the_sidebar_navigation_and_user(): void
    {
        $role = Role::create(['role_name' => 'Staff Inbound']);
        $user = User::factory()->create([
            'role_id' => $role->role_id,
            'name' => 'Kempong',
            'email' => 'kempongjaya@gmail.com',
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ringkasan Inbound')
            ->assertSee('Daftar Purchase Order')
            ->assertSee('Inspeksi QC & Karantina')
            ->assertSee('Putaway & Simpan Rak')
            ->assertSee('Riwayat Mutasi Masuk')
            ->assertSee('Pesan')
            ->assertSee('Notifikasi')
            ->assertSee('Settings')
            ->assertSee('Keluar')
            ->assertSee('Kempong')
            ->assertSee('kempongjaya@gmail.com');
    }
}
