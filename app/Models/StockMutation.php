<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    use HasFactory;

    /**
     * Konstanta jenis mutasi stok (kontrak bersama untuk STR-003 dan STR-004).
     */
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';
    public const TYPE_ADJUSTMENT = 'adjustment';
    public const TYPE_CORRECTION = 'correction';

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'tenant_id',
        'product_id',
        'user_id',
        'type',
        'quantity_change',
        'stock_before',
        'stock_after',
        'reference_type',
        'reference_id',
        'reason',
        'notes',
    ];

    /**
     * Konversi tipe data otomatis saat dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'quantity_change' => 'integer',
            'stock_before'    => 'integer',
            'stock_after'     => 'integer',
            'reference_id'    => 'integer',
        ];
    }

    /**
     * Setiap mutasi stok dimiliki oleh satu toko (tenant).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Setiap mutasi stok merujuk pada satu produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Pengguna yang memicu perubahan stok.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk menyaring riwayat mutasi milik toko yang sedang aktif (multi-tenant).
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Mengembalikan label jenis mutasi dalam bahasa Indonesia untuk tampilan UI.
     */
    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_IN         => 'Barang Masuk',
            self::TYPE_OUT        => 'Penjualan',
            self::TYPE_ADJUSTMENT => 'Penyesuaian Stok',
            self::TYPE_CORRECTION => 'Koreksi Barang Masuk',
            default               => ucfirst($this->type),
        };
    }
}