<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'user_id', 'balance', 'currency'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}