<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'tenant_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relationships
    
    /** Get the wallet associated with the user. */
    public function wallet(): HasOne {
        return $this->hasOne(Wallet::class);
    }

    /** Projects where the user is the client. */
    public function projectsAsClient(): HasMany {
        return $this->hasMany(Project::class, 'client_id');
    }

    /** Projects where the user is the freelancer. */
    public function projectsAsFreelancer(): HasMany {
        return $this->hasMany(Project::class, 'freelancer_id');
    }

    /** Get the owner/tenant this user belongs to. */
    public function tenant(): BelongsTo {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    // Freelancer ne kitni submissions ki hain?
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'freelancer_id');
    }

    public function proposals() 
    { 
        return $this->hasMany(Proposal::class, 'freelancer_id'); 
    }
}