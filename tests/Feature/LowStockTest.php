<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LowStockTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper untuk membuat 1 toko, 1 user, dan 1 kategori uji coba.
     */
    private function createTenantContext(string $suffix): array
    {
        $tenant = Tenant::create([
            'name' => "Toko Uji {$suffix}",
            'phone' => '081234567890',
            'address' => 'Jl. Uji Coba No. 1',
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => "Pemilik {$suffix}",
            'username' => "user_uji_{$suffix}_" . uniqid(),
            'email' => "uji_{$suffix}_" . uniqid() . '@example.com',
            'password' => Hash::make('password123'),
        ]);

        $category = Category::create([
            'tenant_id' => $tenant->id,
            'name' => "Sembako {$suffix}",
            'description' => 'Kategori uji coba',
        ]);

        return [$tenant, $user, $category];
    }

    /**
     * Memastikan badge jumlah stok menipis di sidebar layout utama sesuai ekspektasi.
     */
    private function assertSidebarLowStockBadge(TestResponse $response, int $expectedCount): void
    {
        $this->assertMatchesRegularExpression(
            '/<span>Stok Menipis<\/span>\s*<span class="badge rounded-pill [^"]*">\s*' . $expectedCount . '\s*<\/span>/',
            $response->getContent()
        );
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_stok_menipis(): void
    {
        $response = $this->get(route('low-stock.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_halaman_stok_menipis_menampilkan_urutan_prioritas_dan_badge_sidebar(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('A');

        // 1. Produk Aman (stok > min_stock) -> tidak boleh muncul
        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Produk Aman',
            'unit' => 'pcs',
            'purchase_price' => 5000,
            'selling_price' => 7000,
            'stock' => 20,
            'min_stock' => 5,
        ]);

        // 2. Produk Menipis defisit kecil (min 5 - stok 4 = defisit 1)
        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Produk Menipis Kecil',
            'unit' => 'pcs',
            'purchase_price' => 5000,
            'selling_price' => 7000,
            'stock' => 4,
            'min_stock' => 5,
        ]);

        // 3. Produk Menipis defisit besar (min 10 - stok 2 = defisit 8)
        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Produk Menipis Besar',
            'unit' => 'pcs',
            'purchase_price' => 5000,
            'selling_price' => 7000,
            'stock' => 2,
            'min_stock' => 10,
        ]);

        // 4. Produk Habis (stok = 0) -> wajib paling atas
        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Produk Habis Total',
            'unit' => 'pcs',
            'purchase_price' => 5000,
            'selling_price' => 7000,
            'stock' => 0,
            'min_stock' => 5,
        ]);

        $response = $this->actingAs($user)->get(route('low-stock.index'));

        $response->assertOk();
        $response->assertDontSee('Produk Aman');

        // Pastikan urutan prioritas: Habis -> Defisit Besar -> Defisit Kecil
        $response->assertSeeInOrder([
            'Produk Habis Total',
            'Produk Menipis Besar',
            'Produk Menipis Kecil',
        ]);

        // Pastikan variabel ringkasan controller & badge sidebar dari View Composer layout akurat
        $response->assertViewHas('outOfStockCount', 1);
        $response->assertViewHas('warningStockCount', 2);
        $response->assertViewHas('totalLowStockCount', 3);
        $this->assertSidebarLowStockBadge($response, 3);
    }

    public function test_filter_status_habis_dan_menipis_berjalan_akurat(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Filter');

        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Gula Habis',
            'unit' => 'kg',
            'purchase_price' => 14000,
            'selling_price' => 16000,
            'stock' => 0,
            'min_stock' => 5,
        ]);

        Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Minyak Menipis',
            'unit' => 'pouch',
            'purchase_price' => 16000,
            'selling_price' => 18000,
            'stock' => 2,
            'min_stock' => 5,
        ]);

        // Filter khusus stok habis
        $outResponse = $this->actingAs($user)->get(route('low-stock.index', ['status' => 'out']));
        $outResponse->assertOk()
            ->assertSee('Gula Habis')
            ->assertDontSee('Minyak Menipis');

        // Filter khusus stok menipis
        $warningResponse = $this->actingAs($user)->get(route('low-stock.index', ['status' => 'warning']));
        $warningResponse->assertOk()
            ->assertSee('Minyak Menipis')
            ->assertDontSee('Gula Habis');
    }

    public function test_isolasi_multi_tenant_pada_halaman_stok_menipis_dan_badge(): void
    {
        [$tenantA, $userA, $catA] = $this->createTenantContext('TenantA');
        [$tenantB, $userB, $catB] = $this->createTenantContext('TenantB');

        Product::create([
            'tenant_id' => $tenantA->id,
            'category_id' => $catA->id,
            'name' => 'Barang Kritis Toko A',
            'unit' => 'pcs',
            'purchase_price' => 3000,
            'selling_price' => 4000,
            'stock' => 1,
            'min_stock' => 5,
        ]);

        Product::create([
            'tenant_id' => $tenantB->id,
            'category_id' => $catB->id,
            'name' => 'Barang Kritis Toko B',
            'unit' => 'pcs',
            'purchase_price' => 3000,
            'selling_price' => 4000,
            'stock' => 0,
            'min_stock' => 5,
        ]);

        $response = $this->actingAs($userA)->get(route('low-stock.index'));

        $response->assertOk()
            ->assertSee('Barang Kritis Toko A')
            ->assertDontSee('Barang Kritis Toko B');

        $this->assertSidebarLowStockBadge($response, 1);
    }

    public function test_pintasan_restock_cepat_otomatis_memilih_produk_di_form_barang_masuk(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Restock');

        $product = Product::create([
            'tenant_id' => $tenant->id,
            'category_id' => $category->id,
            'name' => 'Kopi Sachet Kritis',
            'unit' => 'renteng',
            'purchase_price' => 12000,
            'selling_price' => 15000,
            'stock' => 0,
            'min_stock' => 3,
        ]);

        $response = $this->actingAs($user)->get(route('stock-ins.create', ['product_id' => $product->id]));

        $response->assertOk()
            ->assertSee('Kopi Sachet Kritis')
            ->assertSee('selected', false);
    }
}