<?php

namespace App\Http\Controllers;

use Exception;
use Inertia\Inertia;

use App\Models\User;
use App\Models\Escrow;
use App\Models\Project;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Services\EscrowService;
use App\Actions\Projects\CreateProjectAction;

class ProjectController extends Controller
{
    protected $escrowService;

    public function __construct(EscrowService $escrowService)
    {
        $this->escrowService = $escrowService;
    }

    public function index()
    {
        $user = auth()->user();

        // 🚀 Logic: Freelancer should see all open projects + apne hired projects, Client should see sirf apne projects 
        $query = Project::with(['client', 'freelancer']);

        if ($user->role === 'client') {
            // Client should see only their own projects
            $query->where('client_id', $user->id);
        } 
        elseif ($user->role === 'freelancer') {
            // For freelancers, remove global scopes to show both open projects and their hired projects
            $query->withoutGlobalScopes() 
                ->where(function ($q) use ($user) {
                    $q->where('status', 'open') // Marketplace view
                    ->orWhere('freelancer_id', $user->id); // Uske apne hired projects
                });
        }

        $projects = $query->latest()->paginate(10)->withQueryString();

        return Inertia::render('Projects/Index', [
            'projects' => $projects
        ]);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        // Sirf Client hi project create kar sakta hai
        if (auth()->user()->role !== 'client') {
            abort(403, 'Only clients can post projects.');
        }

        return Inertia::render('Projects/Create');
    }

    public function store(Request $request, CreateProjectAction $action)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'budget'      => 'required|numeric|min:5',
        ]);

        try {
            $action->execute($data);
            return redirect()->route('projects.index')
                ->with('success', 'Project posted! Freelancers can now bid.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified project.
     */
    public function show($id) // Note: $id is used instead of Project $project to bypass global scope and show project to freelancers even if they are not hired yet
    {
        // Freelance must see project details even if they are not hired yet, so we bypass global scopes here
        $project = Project::withoutGlobalScopes()
            ->with(['client', 'freelancer', 'escrows', 'submissions.freelancer', 'proposals.freelancer'])
            ->findOrFail($id);

        return Inertia::render('Projects/Show', [
            'project' => $project
        ]);
    }

    public function hireFreelancer(Request $request)
    {
        $request->validate([
            'project_id'    => 'required|exists:projects,id',
            'freelancer_id' => 'required|exists:users,id',
            'amount'        => 'required|numeric|min:5',
        ]);

        // SAFETY CHECK: you cant hire yourself as a freelancer if you are the client
        if ($request->freelancer_id == auth()->id()) {
            return back()->withErrors(['error' => 'You cant hire yourself as you are the client!']);
        }

        $project = Project::findOrFail($request->project_id);
        
        // Check if user is actually a freelancer
        $freelancer = \App\Models\User::find($request->freelancer_id);
        if ($freelancer->role !== 'freelancer') {
            return back()->withErrors(['error' => 'The selected user is not a freelancer.']);
        }

        if ($project->freelancer_id) {
            return back()->withErrors(['error' => 'Freelancer already hired.']);
        }

        try {
            DB::transaction(function () use ($request, $project) {
                // 🚀 YE HAI ASLI LOGIC: Hiring ke waqt wallet se paisa katega aur Escrow mein jayega
                $this->escrowService->lockFunds(
                    auth()->user(), 
                    $request->freelancer_id, 
                    $project->id, 
                    $request->amount
                );

                $project->update([
                    'freelancer_id' => $request->freelancer_id,
                    'status'        => 'hired'
                ]);
            });

            return back()->with('success', 'Payment secured in Escrow and Freelancer hired!');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function approveWork(Escrow $escrow)
    {
        if ($escrow->client_id !== auth()->id()) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($escrow) {
                $this->escrowService->releaseFunds($escrow);
                $escrow->project->update(['status' => 'completed']);
            });

            return back()->with('success', 'Payment released! Project marked as completed.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}