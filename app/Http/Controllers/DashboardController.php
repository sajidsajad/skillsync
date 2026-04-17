<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Proposal;
use App\Models\Submission;
use App\Models\Transaction;

use Exception;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $stats = [];
        $activities = collect(); // Activity collect karne ke liye

        if ($user->role === 'client') {
            // --- 1. Stats Logic ---
            $stats = [
                'active_projects' => Project::where('client_id', $user->id)->whereIn('status', ['open', 'hired'])->count(),
                'total_spent'     => Transaction::where('user_id', $user->id)->where('type', 'debit')->sum('amount'),
                'pending_reviews' => Project::where('client_id', $user->id)->where('status', 'pending_review')->count(),
            ];

            // --- 2. Activity Logic (Client) ---
            // Get latest proposals for client's projects
            $proposals = Proposal::whereIn('project_id', Project::where('client_id', $user->id)->pluck('id'))
                ->with(['freelancer', 'project'])
                ->latest()->take(3)->get()
                ->map(fn($p) => [
                    'text' => "{$p->freelancer->name} sent a proposal for \"{$p->project->title}\"",
                    'time' => $p->created_at->diffForHumans(),
                    'type' => 'proposal'
                ]);

            // Get latest work submissions
            $submissions = Submission::whereIn('project_id', Project::where('client_id', $user->id)->pluck('id'))
                ->with(['freelancer', 'project'])
                ->latest()->take(3)->get()
                ->map(fn($s) => [
                    'text' => "{$s->freelancer->name} submitted work for \"{$s->project->title}\"",
                    'time' => $s->created_at->diffForHumans(),
                    'type' => 'work'
                ]);

            $activities = $activities->concat($proposals)->concat($submissions);

        } else {
            // --- 1. Stats Logic (Freelancer) ---
            $stats = [
                'active_jobs'    => Project::withoutGlobalScopes()->where('freelancer_id', $user->id)->where('status', 'hired')->count(),
                'total_earnings' => Transaction::where('user_id', $user->id)->where('type', 'credit')->sum('amount'),
                'proposals_sent' => Proposal::where('freelancer_id', $user->id)->count(),
            ];

            // --- 2. Activity Logic (Freelancer) ---
            // Being hired notification
            $hired = Project::withoutGlobalScopes()
                ->where('freelancer_id', $user->id)
                ->where('status', 'hired')
                ->latest()->take(3)->get()
                ->map(fn($p) => [
                    'text' => "You were hired for project \"{$p->title}\"",
                    'time' => $p->updated_at->diffForHumans(),
                    'type' => 'hired'
                ]);

            // Payment notifications
            $payments = Transaction::where('user_id', $user->id)
                ->where('type', 'credit')
                ->latest()->take(3)->get()
                ->map(fn($t) => [
                    'text' => "Payment of \${$t->amount} received successfully",
                    'time' => $t->created_at->diffForHumans(),
                    'type' => 'payment'
                ]);

            $activities = $activities->concat($hired)->concat($payments);
        }

        // Sabko mix karke latest 3 nikaalein
        $recentActivities = $activities->sortByDesc(function ($activity) {
            return $activity['time']; // Ye DiffForHumans hai, ideally sorting created_at se honi chahiye map se pehle
        })->take(3)->values();

        return Inertia::render('Dashboard', [
            'stats'      => $stats,
            'activities' => $recentActivities // 👈 Dynamic Activities
        ]);
    }
}