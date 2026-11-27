<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_log_in_and_access_admin_pages(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'SecurePassword123!',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'SecurePassword123!',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('layanan.index'))->assertOk();
        $this->get(route('laporan.index'))->assertOk();
    }

    public function test_cashier_can_log_in_but_cannot_access_admin_pages(): void
    {
        $cashier = User::factory()->create([
            'email' => 'kasir@example.test',
            'password' => 'SecurePassword123!',
            'role' => 'kasir',
        ]);

        $this->post(route('login.store'), [
            'email' => $cashier->email,
            'password' => 'SecurePassword123!',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($cashier);
        $this->get(route('transaksi.index'))->assertOk();
        $this->get(route('layanan.index'))->assertForbidden();
        $this->get(route('laporan.index'))->assertForbidden();
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        $this->post(route('login.store'), [
            'email' => 'missing@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
