<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Debt;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DebtTest extends TestCase
{
    use RefreshDatabase;

    private function createTenantContext(string $suffix): array
    {
        $tenant = Tenant::create([
            'name'    => "Warung Uji {$suffix}",
            'phone'   => '081234567890',
            'address' => 'Jl. Pakem Kaliurang',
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
            'description' => 'Kategori pengujian piutang',
        ]);

        return [$tenant, $user, $category];
    }

    public function test_tamu_tidak_bisa_mengakses_halaman_utang_pelanggan(): void
    {
        $this->get(route('debts.index'))->assertRedirect(route('login'));
        $this->get(route('debts.create'))->assertRedirect(route('login'));
    }

    public function test_transaksi_kasir_metode_utang_otomatis_membuat_catatan_piutang(): void
    {
        [$tenant, $user, $category] = $this->createTenantContext('AutoDebt');

        $beras = Product::create([
            'tenant_id'      => $tenant->id,
            'category_id'    => $category->id,
            'name'           => 'Beras 5kg',
            'unit'           => 'sak',
            'purchase_price' => 65000,
            'selling_price'  => 75000,
            'stock'          => 10,
            'min_stock'      => 2,
        ]);

        $this->actingAs($user)->post(route('transactions.store'), [
            'payment_method' => Transaction::METHOD_DEBT,
            'customer_name'  => 'Bu Siti',
            'customer_phone' => '081299988877',
            'notes'          => 'Ambil dulu bayar gajian',
            'items'          => [
                ['product_id' => $beras->id, 'quantity' => 2],
            ],
        ])->assertRedirect();

        $transaction = Transaction::where('tenant_id', $tenant->id)->firstOrFail();

        $this->assertDatabaseHas('debts', [
            'tenant_id'      => $tenant->id,
            'transaction_id' => $transaction->id,
            'customer_name'  => 'Bu Siti',
            'customer_phone' => '081299988877',
            'total_debt'     => 150000,
            'paid_amount'    => 0,
            'remaining_debt' => 150000,
            'status'         => Debt::STATUS_UNPAID,
        ]);
    }

    public function test_pencatatan_utang_manual_berhasil_disimpan(): void
    {
        [$tenant, $user] = $this->createTenantContext('ManualDebt');

        $response = $this->actingAs($user)->post(route('debts.store'), [
            'customer_name'  => 'Pak RT',
            'customer_phone' => '085712345678',
            'total_debt'     => 85000,
            'due_date'       => now()->addDays(7)->toDateString(),
            'notes'          => 'Saldo kasbon buku lama',
        ]);

        $debt = Debt::where('tenant_id', $tenant->id)->first();
        $this->assertNotNull($debt);
        $response->assertRedirect(route('debts.show', $debt));

        $this->assertNull($debt->transaction_id);
        $this->assertEquals(85000, (float) $debt->remaining_debt);
        $this->assertSame(Debt::STATUS_UNPAID, $debt->status);
    }

    public function test_pembayaran_cicilan_dan_pelunasan_memperbarui_status_utang(): void
    {
        [$tenant, $user] = $this->createTenantContext('Installment');

        $debt = Debt::create([
            'tenant_id'      => $tenant->id,
            'user_id'        => $user->id,
            'customer_name'  => 'Mas Anton',
            'total_debt'     => 100000,
            'paid_amount'    => 0,
            'remaining_debt' => 100000,
            'status'         => Debt::STATUS_UNPAID,
        ]);

        // 1. Cicilan pertama Rp 40.000 -> status berubah menjadi partial
        $this->actingAs($user)
            ->post(route('debts.payments.store', $debt), [
                'amount' => 40000,
                'notes'  => 'Cicilan ke-1',
            ])
            ->assertRedirect(route('debts.show', $debt));

        $debt->refresh();
        $this->assertEquals(40000, (float) $debt->paid_amount);
        $this->assertEquals(60000, (float) $debt->remaining_debt);
        $this->assertSame(Debt::STATUS_PARTIAL, $debt->status);

        // 2. Pelunasan sisa Rp 60.000 -> status berubah menjadi paid
        $this->actingAs($user)
            ->post(route('debts.payments.store', $debt), [
                'amount' => 60000,
                'notes'  => 'Pelunasan',
            ])
            ->assertRedirect(route('debts.show', $debt));

        $debt->refresh();
        $this->assertEquals(100000, (float) $debt->paid_amount);
        $this->assertEquals(0, (float) $debt->remaining_debt);
        $this->assertSame(Debt::STATUS_PAID, $debt->status);
        $this->assertCount(2, $debt->payments);
    }

    public function test_pembayaran_ditolak_jika_melebihi_sisa_utang_atau_sudah_lunas(): void
    {
        [$tenant, $user] = $this->createTenantContext('Overpay');

        $debt = Debt::create([
            'tenant_id'      => $tenant->id,
            'user_id'        => $user->id,
            'customer_name'  => 'Mbak Rina',
            'total_debt'     => 50000,
            'paid_amount'    => 0,
            'remaining_debt' => 50000,
            'status'         => Debt::STATUS_UNPAID,
        ]);

        // Melebihi sisa utang
        $this->actingAs($user)
            ->post(route('debts.payments.store', $debt), ['amount' => 75000])
            ->assertSessionHasErrors('amount');

        $this->assertEquals(50000, (float) $debt->fresh()->remaining_debt);

        // Lunasi penuh
        $this->actingAs($user)
            ->post(route('debts.payments.store', $debt), ['amount' => 50000]);

        // Coba bayar lagi saat sudah lunas
        $this->actingAs($user)
            ->post(route('debts.payments.store', $debt), ['amount' => 1000])
            ->assertSessionHasErrors('amount');
    }

    public function test_isolasi_multi_tenant_mencegah_akses_utang_toko_lain(): void
    {
        [$tenantA, $userA] = $this->createTenantContext('TenantA');
        [$tenantB, $userB] = $this->createTenantContext('TenantB');

        $debtB = Debt::create([
            'tenant_id'      => $tenantB->id,
            'user_id'        => $userB->id,
            'customer_name'  => 'Pelanggan Toko B',
            'total_debt'     => 30000,
            'paid_amount'    => 0,
            'remaining_debt' => 30000,
            'status'         => Debt::STATUS_UNPAID,
        ]);

        $this->actingAs($userA)
            ->get(route('debts.show', $debtB))
            ->assertForbidden();

        $this->actingAs($userA)
            ->post(route('debts.payments.store', $debtB), ['amount' => 10000])
            ->assertForbidden();
    }
}