<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    protected $fillable = ['project_id', 'freelancer_id', 'content', 'link', 'file_path'];

    // Kis project ki submission hai?
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Kisne submit kiya?
    public function freelancer()
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    // Future-ready URL helper
    public function getFileUrlAttribute()
    {
        return $this->file_path ? Storage::disk(config('filesystems.default'))->url($this->file_path) : null;
    }
}
