<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'tenant_id',
        'category_id',
        'name',
        'unit',
        'purchase_price',
        'selling_price',
        'stock',
        'min_stock',
        'lead_time',
    ];

    /**
     * Konversi tipe data otomatis saat dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price'  => 'decimal:2',
            'stock'          => 'integer',
            'min_stock'      => 'integer',
            'lead_time'      => 'integer',
        ];
    }

    /**
     * Setiap produk dimiliki oleh satu toko (tenant).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Setiap produk termasuk dalam satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Satu produk dapat memiliki banyak catatan barang masuk.
     */
    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }

    /**
     * Satu produk dapat memiliki banyak catatan riwayat mutasi stok.
     */
    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    /**
     * Satu produk dapat muncul dalam banyak rincian transaksi penjualan.
     */
    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Scope untuk menyaring produk milik toko yang sedang aktif (multi-tenant).
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope untuk produk dengan stok menipis atau habis (stock <= min_stock).
     */
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    /**
     * Scope khusus untuk produk yang stoknya benar-benar habis (stock = 0).
     */
    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock', 0);
    }

    /**
     * Scope khusus untuk produk yang stoknya menipis tetapi belum habis (0 < stock <= min_stock).
     */
    public function scopeWarningStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'min_stock');
    }

    /**
     * Mengecek apakah stok produk sudah habis.
     */
    public function isOutOfStock(): bool
    {
        return $this->stock === 0;
    }

    /**
     * Mengecek apakah stok produk sudah mencapai atau di bawah batas minimum.
     */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    /**
     * Menghitung selisih kekurangan stok terhadap batas minimum.
     */
    public function stockDeficit(): int
    {
        return max(0, $this->min_stock - $this->stock);
    }
}