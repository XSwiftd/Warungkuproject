<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Daftar pilihan pertanyaan keamanan untuk pemulihan password.
     */
    public const SECURITY_QUESTIONS = [
        'Apa nama hewan peliharaan pertama Anda?',
        'Di kota mana Anda dilahirkan?',
        'Siapa nama guru favorit Anda saat sekolah dasar?',
        'Apa makanan tradisional favorit Anda?',
        'Siapa nama panggilan masa kecil Anda?',
    ];

    /**
     * Kolom yang diizinkan untuk diisi secara massal (mass assignment).
     */
    protected $fillable = [
        'tenant_id',
        'name',
        'username',
        'email',
        'password',
        'role',
        'security_question',
        'security_answer',
    ];

    /**
     * Kolom yang disembunyikan saat data dikonversi ke array/JSON.
     */
    protected $hidden = [
        'password',
        'security_answer',
        'remember_token',
    ];

    /**
     * Konversi tipe data otomatis.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'security_answer' => 'hashed',
        ];
    }

    /**
     * Setiap pengguna terikat pada satu toko (tenant).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}