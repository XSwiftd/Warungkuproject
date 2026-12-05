<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'unit_price',
        'purchase_price',
        'subtotal',
    ];

    /**
     * Konversi tipe data otomatis saat dibaca dari database.
     */
    protected function casts(): array
    {
        return [
            'quantity'       => 'integer',
            'unit_price'     => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'subtotal'       => 'decimal:2',
        ];
    }

    /**
     * Setiap item merujuk ke satu header transaksi.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Setiap item merujuk ke satu produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Menghitung estimasi laba kotor dari item transaksi ini.
     */
    public function profit(): float
    {
        return ((float) $this->unit_price - (float) $this->purchase_price) * $this->quantity;
    }
}