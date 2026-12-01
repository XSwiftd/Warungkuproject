<?php

namespace App\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    /**
     * Otomatis dijalankan oleh Eloquent pada setiap model yang memakai Trait ini.
     */
    protected static function bootBelongsToTenant(): void
    {
        // 1. Otomatis mengisi tenant_id saat menyimpan data baru
        static::creating(function ($model) {
            if (empty($model->tenant_id) && Auth::check() && Auth::user()->tenant_id) {
                $model->tenant_id = Auth::user()->tenant_id;
            }
        });

        // 2. Otomatis memfilter semua query SELECT/UPDATE/DELETE hanya untuk toko yang sedang login
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Auth::check() && Auth::user()->tenant_id) {
                $table = $builder->getModel()->getTable();
                $builder->where("{$table}.tenant_id", Auth::user()->tenant_id);
            }
        });
    }

    /**
     * Relasi standar menuju toko (Tenant) pemilik data.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}