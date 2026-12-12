<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Jualan dicatat,')
            ->assertSee('Dashboard Ringkasan Toko')
            ->assertSee('Buku Piutang Pelanggan')
            ->assertSee('Daftarkan toko saya')
            ->assertSee(route('register'));
    }

    public function test_authenticated_user_is_redirected_to_the_dashboard(): void
    {
        $tenant = Tenant::create([
            'name'    => 'Warung Uji Landing',
            'phone'   => '081234567890',
            'address' => 'Jl. Kaliurang KM 14',
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name'      => 'Pemilik Uji',
            'username'  => 'pemilik_landing_' . uniqid(),
            'email'     => 'pemilik_landing_' . uniqid() . '@example.com',
            'password'  => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}
