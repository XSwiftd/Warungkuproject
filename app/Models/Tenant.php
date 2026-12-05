<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    /**
     * Satu toko dapat memiliki banyak pengguna.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Satu toko dapat memiliki banyak kategori produk.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Satu toko dapat memiliki banyak produk.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Satu toko dapat memiliki banyak catatan barang masuk.
     */
    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }

    /**
     * Satu toko dapat memiliki banyak catatan mutasi stok.
     */
    public function stockMutations(): HasMany
    {
        return $this->hasMany(StockMutation::class);
    }

    /**
     * Satu toko dapat memiliki banyak transaksi penjualan.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Satu toko dapat memiliki banyak catatan piutang/utang pelanggan.
     */
    public function debts(): HasMany
    {
        return $this->hasMany(Debt::class);
    }
}