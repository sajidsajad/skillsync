<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Submission;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SubmissionController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'content' => 'required|string|min:20',
            'link'    => 'nullable|url',
            'file'    => 'nullable|file|max:10240', 
        ]);

        try {
            return DB::transaction(function () use ($request, $project) {
                $filePath = null;

                if ($request->hasFile('file')) {
                    // 🚀 Magic Line: Ye .env se uthayega ki kahan save karna hai
                    $disk = config('filesystems.default'); 
                    $filePath = $request->file('file')->store('submissions', $disk);
                }

                Submission::create([
                    'project_id'    => $project->id,
                    'freelancer_id' => auth()->id(),
                    'content'       => $request->content,
                    'link'          => $request->link,
                    'file_path'     => $filePath,
                ]);

                $project->update(['status' => 'pending_review']);

                return back()->with('success', 'Work submitted! Client has been notified.');
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
