<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debt extends Model
{
    use HasFactory;

    /**
     * Konstanta status piutang pelanggan.
     */
    public const STATUS_UNPAID  = 'unpaid';
    public const STATUS_PARTIAL = 'partial';
    public const STATUS_PAID    = 'paid';

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'tenant_id',
        'transaction_id',
        'user_id',
        'customer_name',
        'customer_phone',
        'total_debt',
        'paid_amount',
        'remaining_debt',
        'status',
        'due_date',
        'notes',
    ];

    /**
     * Konversi tipe data otomatis saat dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'total_debt'     => 'decimal:2',
            'paid_amount'    => 'decimal:2',
            'remaining_debt' => 'decimal:2',
            'due_date'       => 'date',
        ];
    }

    /**
     * Setiap catatan utang dimiliki oleh satu toko (tenant).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Transaksi kasir asal jika utang berasal dari penjualan kasir (nullable jika input manual).
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Kasir/pengguna yang mencatat piutang.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu catatan utang memiliki banyak riwayat pembayaran cicilan/pelunasan.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(DebtPayment::class)->orderByDesc('payment_date')->orderByDesc('id');
    }

    /**
     * Scope untuk menyaring utang milik toko yang sedang aktif (multi-tenant).
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope khusus untuk piutang yang belum lunas (unpaid atau partial).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_UNPAID, self::STATUS_PARTIAL]);
    }

    /**
     * Mengecek apakah piutang sudah lunas.
     */
    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID || (float) $this->remaining_debt <= 0;
    }

    /**
     * Mengecek apakah piutang sudah melewati tanggal jatuh tempo dan belum lunas.
     */
    public function isOverdue(): bool
    {
        return ! $this->isPaid()
            && $this->due_date !== null
            && $this->due_date->lt(today());
    }

    /**
     * Mengembalikan label status piutang dalam bahasa Indonesia.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UNPAID  => 'Belum Dibayar',
            self::STATUS_PARTIAL => 'Dicicil',
            self::STATUS_PAID    => 'Lunas',
            default              => ucfirst($this->status),
        };
    }
}