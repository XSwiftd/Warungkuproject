<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use App\Services\RestockRecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RestockTest extends TestCase
{
    use RefreshDatabase;

    private function createTenantContext(string $suffix): array
    {
        $tenant = Tenant::create([
            'name'    => "Warung Uji {$suffix}",
            'phone'   => '081234567890',
            'address' => 'Jl. Kaliurang KM 16',
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name'      => "Pemilik {$suffix}",
            'username'  => "owner_{$suffix}_" . uniqid(),
            'email'     => "owner_{$suffix}_" . uniqid() . '@example.com',
            'password'  => Hash::make('password123'),
        ]);

        $category = Category::create([
            'tenant_id'   => $tenant->id,
            'name'        => "Sembako {$suffix}",
            'description' => 'Kategori pengujian restock',
        ]);

        return [$tenant, $user, $category];
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_rekomendasi_restock(): void
    {
        $this->get(route('restock.index'))->assertRedirect(route('login'));
    }

    public function test_service_menghitung_rekomendasi_berdasarkan_penjualan_dan_mengabaikan_stok_aman(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Calc');

        // 1. Produk kritis: stok habis (0) & punya riwayat penjualan 14 unit dalam 14 hari (1/hari)
        $beras = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Beras 5kg',
            'unit'           => 'sak',
            'purchase_price' => 65000,
            'selling_price'  => 75000,
            'stock'          => 0,
            'min_stock'      => 3,
            'lead_time'      => 2,
        ]);

        // 2. Produk prioritas tinggi: stok di bawah min_stock (2 <= 5)
        $gula = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Gula Pasir 1kg',
            'unit'           => 'kg',
            'purchase_price' => 14000,
            'selling_price'  => 17000,
            'stock'          => 2,
            'min_stock'      => 5,
            'lead_time'      => 1,
        ]);

        // 3. Produk aman: stok melimpah (50) dan tidak ada penjualan mendesak
        $garam = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Garam Dapur',
            'unit'           => 'bungkus',
            'purchase_price' => 2000,
            'selling_price'  => 3000,
            'stock'          => 50,
            'min_stock'      => 5,
            'lead_time'      => 1,
        ]);

        // Catat transaksi penjualan 14 unit Beras dalam 14 hari terakhir
        $trx = Transaction::create([
            'tenant_id'        => $tenant->id,
            'user_id'          => $user->id,
            'invoice_number'   => 'TRX-20261205-0001',
            'transaction_date' => now()->subDays(2),
            'payment_method'   => Transaction::METHOD_CASH,
            'total_amount'     => 1050000,
            'paid_amount'      => 1050000,
            'change_amount'    => 0,
        ]);

        $trx->items()->create([
            'product_id'     => $beras->id,
            'quantity'       => 14,
            'unit_price'     => 75000,
            'purchase_price' => 65000,
            'subtotal'       => 1050000,
        ]);

        $service = new RestockRecommendationService();
        $results = $service->getRecommendations($tenant->id, 14);

        $this->assertCount(2, $results);
        $this->assertSame($beras->id, $results[0]['product']->id);
        $this->assertSame('critical', $results[0]['priority']);
        // avg_daily_sales = 1, lead_time = 2, buffer = 7 -> targetStock = 9, stock = 0 -> recommended_qty = 9
        $this->assertSame(9, $results[0]['recommended_qty']);

        $this->assertSame($gula->id, $results[1]['product']->id);
        $this->assertSame('high', $results[1]['priority']);

        // Produk garam tidak masuk rekomendasi karena stok aman
        $this->assertFalse($results->pluck('product.id')->contains($garam->id));
    }

    public function test_halaman_rekomendasi_restock_menampilkan_produk_prioritas_dan_filter(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Page');

        Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Minyak Goreng 1L',
            'unit'           => 'pouch',
            'purchase_price' => 15000,
            'selling_price'  => 18000,
            'stock'          => 0,
            'min_stock'      => 4,
            'lead_time'      => 2,
        ]);

        $this->actingAs($user)
            ->get(route('restock.index'))
            ->assertOk()
            ->assertSee('Minyak Goreng 1L')
            ->assertSee('Segera Kulakan');
    }

    public function test_pintasan_catat_kulakan_mengisi_produk_dan_jumlah_rekomendasi(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Shortcut');

        $kopi = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Kopi Sachet',
            'unit'           => 'renteng',
            'purchase_price' => 11000,
            'selling_price'  => 15000,
            'stock'          => 1,
            'min_stock'      => 6,
            'lead_time'      => 1,
        ]);

        $this->actingAs($user)
            ->get(route('stock-ins.create', ['product_id' => $kopi->id, 'quantity' => 12]))
            ->assertOk()
            ->assertSee('value="12"', false);
    }

    public function test_isolasi_multi_tenant_tidak_menampilkan_produk_toko_lain(): void
    {
        [$tenantA, $userA, $catA] = $this->createTenantContext('TenantA');
        [$tenantB, $userB, $catB] = $this->createTenantContext('TenantB');

        Product::create([
            'tenant_id'      => $tenantB->id,
            'category_id'    => $catB->id,
            'name'           => 'Produk Rahasia Toko B',
            'unit'           => 'pcs',
            'purchase_price' => 5000,
            'selling_price'  => 7000,
            'stock'          => 0,
            'min_stock'      => 5,
            'lead_time'      => 1,
        ]);

        $this->actingAs($userA)
            ->get(route('restock.index'))
            ->assertOk()
            ->assertDontSee('Produk Rahasia Toko B');
    }
}