<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Konstanta metode pembayaran (kontrak bersama untuk STR-004 dan STR-005).
     */
    public const METHOD_CASH = 'cash';
    public const METHOD_DEBT = 'debt';

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'tenant_id',
        'user_id',
        'invoice_number',
        'transaction_date',
        'payment_method',
        'customer_name',
        'customer_phone',
        'total_amount',
        'paid_amount',
        'change_amount',
        'notes',
    ];

    /**
     * Konversi tipe data otomatis saat dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'total_amount'     => 'decimal:2',
            'paid_amount'      => 'decimal:2',
            'change_amount'    => 'decimal:2',
        ];
    }

    /**
     * Setiap transaksi dimiliki oleh satu toko (tenant).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Kasir/pengguna yang mencatat transaksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu transaksi memiliki satu atau banyak rincian item produk.
     */
    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Catatan piutang pelanggan jika transaksi ini dibayar dengan metode kasbon/utang.
     */
    public function debt(): HasOne
    {
        return $this->hasOne(Debt::class);
    }

    /**
     * Scope untuk menyaring transaksi milik toko yang sedang aktif (multi-tenant).
     */
    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Mengecek apakah transaksi ini dibayar menggunakan metode kasbon/utang.
     */
    public function isDebt(): bool
    {
        return $this->payment_method === self::METHOD_DEBT;
    }

    /**
     * Mengembalikan label metode pembayaran dalam bahasa Indonesia.
     */
    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            self::METHOD_CASH => 'Tunai',
            self::METHOD_DEBT => 'Utang / Kasbon',
            default           => ucfirst($this->payment_method),
        };
    }

    /**
     * Menghasilkan nomor nota unik per toko berdasarkan tanggal transaksi (TRX-YYYYMMDD-XXXX).
     */
    public static function generateInvoiceNumber(int $tenantId, ?Carbon $date = null): string
    {
        $date = $date ?? now();
        $prefix = 'TRX-' . $date->format('Ymd') . '-';

        $lastInvoice = static::where('tenant_id', $tenantId)
            ->where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $nextNumber = 1;
        if ($lastInvoice) {
            $lastSequence = (int) substr($lastInvoice, strlen($prefix));
            $nextNumber = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}