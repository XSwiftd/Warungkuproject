<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMutation;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private function createTenantContext(string $suffix): array
    {
        $tenant = Tenant::create([
            'name'    => "Warung Uji {$suffix}",
            'phone'   => '081234567890',
            'address' => 'Jl. Kaliurang KM 14',
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'name'      => "Kasir {$suffix}",
            'username'  => "kasir_{$suffix}_" . uniqid(),
            'email'     => "kasir_{$suffix}_" . uniqid() . '@example.com',
            'password'  => Hash::make('password123'),
        ]);

        $category = Category::create([
            'tenant_id'   => $tenant->id,
            'name'        => "Sembako {$suffix}",
            'description' => 'Kategori pengujian transaksi',
        ]);

        return [$tenant, $user, $category];
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_transaksi(): void
    {
        $this->get(route('transactions.index'))->assertRedirect(route('login'));
        $this->get(route('transactions.create'))->assertRedirect(route('login'));
    }

    public function test_transaksi_tunai_multi_item_mengurangi_stok_dan_mencatat_mutasi_keluar(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Cash');

        $beras = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Beras 5kg',
            'unit'           => 'sak',
            'purchase_price' => 65000,
            'selling_price'  => 72000,
            'stock'          => 10,
            'min_stock'      => 3,
        ]);

        $gula = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Gula Pasir 1kg',
            'unit'           => 'kg',
            'purchase_price' => 14000,
            'selling_price'  => 17000,
            'stock'          => 20,
            'min_stock'      => 5,
        ]);

        // Total belanja: (2 * 72.000) + (3 * 17.000) = 144.000 + 51.000 = 195.000
        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'payment_method' => Transaction::METHOD_CASH,
            'paid_amount'    => 200000,
            'customer_name'  => 'Pak Budi',
            'items'          => [
                ['product_id' => $beras->id, 'quantity' => 2],
                ['product_id' => $gula->id, 'quantity' => 3],
            ],
        ]);

        $transaction = Transaction::where('tenant_id', $tenant->id)->first();
        $this->assertNotNull($transaction);
        $response->assertRedirect(route('transactions.show', $transaction));

        $this->assertEquals(195000, (float) $transaction->total_amount);
        $this->assertEquals(200000, (float) $transaction->paid_amount);
        $this->assertEquals(5000, (float) $transaction->change_amount);
        $this->assertCount(2, $transaction->items);

        // Pastikan stok berkurang
        $this->assertSame(8, $beras->fresh()->stock);
        $this->assertSame(17, $gula->fresh()->stock);

        // Pastikan mutasi keluar (TYPE_OUT) tercatat untuk kedua produk
        $this->assertDatabaseHas('stock_mutations', [
            'tenant_id'       => $tenant->id,
            'product_id'      => $beras->id,
            'type'            => StockMutation::TYPE_OUT,
            'quantity_change' => -2,
            'stock_before'    => 10,
            'stock_after'     => 8,
            'reference_type'  => 'transaction',
            'reference_id'    => $transaction->id,
        ]);

        $this->assertDatabaseHas('stock_mutations', [
            'tenant_id'       => $tenant->id,
            'product_id'      => $gula->id,
            'type'            => StockMutation::TYPE_OUT,
            'quantity_change' => -3,
            'stock_before'    => 20,
            'stock_after'     => 17,
            'reference_type'  => 'transaction',
            'reference_id'    => $transaction->id,
        ]);
    }

    public function test_transaksi_gagal_jika_stok_tidak_mencukupi(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('LowStock');

        $minyak = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Minyak Goreng 1L',
            'unit'           => 'pouch',
            'purchase_price' => 15000,
            'selling_price'  => 18000,
            'stock'          => 2,
            'min_stock'      => 5,
        ]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'payment_method' => Transaction::METHOD_CASH,
            'paid_amount'    => 100000,
            'items'          => [
                ['product_id' => $minyak->id, 'quantity' => 5],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.quantity');
        $this->assertSame(2, $minyak->fresh()->stock);
        $this->assertSame(0, Transaction::where('tenant_id', $tenant->id)->count());
    }

    public function test_transaksi_tunai_gagal_jika_uang_bayar_kurang(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('ShortCash');

        $kopi = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Kopi Hitam',
            'unit'           => 'renteng',
            'purchase_price' => 10000,
            'selling_price'  => 15000,
            'stock'          => 10,
            'min_stock'      => 2,
        ]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'payment_method' => Transaction::METHOD_CASH,
            'paid_amount'    => 10000,
            'items'          => [
                ['product_id' => $kopi->id, 'quantity' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('paid_amount');
        $this->assertSame(10, $kopi->fresh()->stock);
    }

    public function test_transaksi_utang_wajib_nama_pelanggan_dan_tersimpan_dengan_benar(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('Debt');

        $telur = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Telur Ayam 1kg',
            'unit'           => 'kg',
            'purchase_price' => 25000,
            'selling_price'  => 28000,
            'stock'          => 15,
            'min_stock'      => 5,
        ]);

        // Gagal jika nama pelanggan kosong
        $failResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'payment_method' => Transaction::METHOD_DEBT,
            'items'          => [
                ['product_id' => $telur->id, 'quantity' => 2],
            ],
        ]);
        $failResponse->assertSessionHasErrors('customer_name');

        // Berhasil jika nama pelanggan diisi
        $okResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'payment_method' => Transaction::METHOD_DEBT,
            'customer_name'  => 'Bu Siti',
            'customer_phone' => '08987654321',
            'items'          => [
                ['product_id' => $telur->id, 'quantity' => 2],
            ],
        ]);

        $transaction = Transaction::where('tenant_id', $tenant->id)->first();
        $this->assertNotNull($transaction);
        $okResponse->assertRedirect(route('transactions.show', $transaction));

        $this->assertSame(Transaction::METHOD_DEBT, $transaction->payment_method);
        $this->assertSame('Bu Siti', $transaction->customer_name);
        $this->assertEquals(56000, (float) $transaction->total_amount);
        $this->assertEquals(0, (float) $transaction->paid_amount);
        $this->assertSame(13, $telur->fresh()->stock);
    }

    public function test_isolasi_multi_tenant_mencegah_akses_nota_toko_lain(): void
    {
        [$tenantA, $userA, $catA] = $this->createTenantContext('TenantA');
        [$tenantB, $userB, $catB] = $this->createTenantContext('TenantB');

        $trxB = Transaction::create([
            'tenant_id'        => $tenantB->id,
            'user_id'          => $userB->id,
            'invoice_number'   => 'TRX-20261205-0001',
            'transaction_date' => now(),
            'payment_method'   => Transaction::METHOD_CASH,
            'total_amount'     => 25000,
            'paid_amount'      => 25000,
            'change_amount'    => 0,
        ]);

        $this->actingAs($userA)
            ->get(route('transactions.show', $trxB))
            ->assertForbidden();
    }
}