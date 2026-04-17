<?php

namespace App\Traits;

use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    /**
     * Boot the trait.
     * Laravel automatically calls methods starting with 'boot' followed by the trait name.
     */
    protected static function bootBelongsToTenant(): void
    {
        // 1. SELECT Filter: Apply the global scope to filter all queries by tenant_id
        static::addGlobalScope(new TenantScope);

        // 2. INSERT Auto-fill: Set tenant_id automatically when a new record is created
        static::creating(function ($model) {
            if (Auth::check() && ! $model->tenant_id) {
                // Agar user login hai, toh uska tenant_id model mein daal do
                $model->tenant_id = Auth::user()->tenant_id;
            }
        });
    }
}