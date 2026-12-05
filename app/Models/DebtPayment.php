<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebtPayment extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'debt_id',
        'user_id',
        'payment_date',
        'amount',
        'notes',
    ];

    /**
     * Konversi tipe data otomatis saat dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'payment_date' => 'datetime',
            'amount'       => 'decimal:2',
        ];
    }

    /**
     * Setiap pembayaran merujuk ke satu catatan utang pelanggan.
     */
    public function debt(): BelongsTo
    {
        return $this->belongsTo(Debt::class);
    }

    /**
     * Kasir/pengguna yang menerima pembayaran cicilan/pelunasan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}