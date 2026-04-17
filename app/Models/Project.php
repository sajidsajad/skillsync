<?php

namespace App\Models;

use App\Models\Escrow;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Project extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'client_id', 'freelancer_id', 'title', 'description', 'budget', 'status'
    ];

    /** The client who posted the project. */
    public function client(): BelongsTo {
        return $this->belongsTo(User::class, 'client_id');
    }

    /** The freelancer working on the project. */
    public function freelancer(): BelongsTo {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    /** Milestones linked to this project. */
    public function milestones(): HasMany {
        return $this->hasMany(Milestone::class);
    }

    /**
     * Get all escrow records for the project.
     */
    public function escrows(): HasMany
    {
        return $this->hasMany(Escrow::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    // Latest submission nikalne ke liye
    public function latestSubmission()
    {
        return $this->hasOne(Submission::class)->latestOfMany();
    }

    public function proposals() 
    { 
        return $this->hasMany(Proposal::class); 
    }
}


