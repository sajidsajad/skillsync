<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // 1. Check karo user login hai ya nahi
        // 2. Admin ko filter mat karo (Admin sab dekh sakta hai)
        if (Auth::check() && Auth::user()->role !== 'admin') {
            
            // 3. Query mein 'where' clause add karo
            // Hum $model->getTable() use karte hain taaki table name conflicts na hon
            $builder->where($model->getTable() . '.tenant_id', Auth::user()->tenant_id);
        }
    }
}