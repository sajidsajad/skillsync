<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'user_id', 'amount', 'type', 'description', 'reference_id'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
