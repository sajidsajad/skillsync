<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;

class ProposalController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'amount'     => 'required|numeric|min:5',
            'message'    => 'required|string|min:10',
        ]);

        // Check if freelancer already bid
        $exists = Proposal::where('project_id', $data['project_id'])
                         ->where('freelancer_id', auth()->id())
                         ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'you have already submitted a proposal for this project!']);
        }

        Proposal::create([
            'project_id'    => $data['project_id'],
            'freelancer_id' => auth()->id(),
            'amount'        => $data['amount'],
            'message'       => $data['message'],
        ]);

        return back()->with('success', 'your proposal has been submitted!');
    }
}