<?php

namespace App\Actions\Projects;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class CreateProjectAction
{
    public function execute(array $data): Project
    {
        // Yahan paisa nahi katega. Sirf project post hoga.
        return Project::create([
            'client_id'   => Auth::id(),
            'title'       => $data['title'],
            'description' => $data['description'],
            'budget'      => $data['budget'],
            'status'      => 'open', // New project hamesha 'open' hota hai
        ]);
    }
}