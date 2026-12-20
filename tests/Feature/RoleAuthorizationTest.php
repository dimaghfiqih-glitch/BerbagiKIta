<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Selamat datang di halaman Admin BerbagiKita.');
    }

    public function test_donatur_cannot_access_admin_page(): void
    {
        $donatur = User::factory()->create([
            'role' => 'donatur',
        ]);

        $this->actingAs($donatur)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_guest_cannot_access_admin_page(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }
}
