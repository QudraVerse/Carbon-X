<?php
namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\likes;
use App\Models\Matchs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line
use App\Models\Pagesstyle;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // Add this line to import the Validator facade

class MatchsController extends Controller

{
    public function index()
    {
        $matches = Matchs::with(['candidate.user', 'mission.recruiter.user', 'mission.recruiter.company'])->get();
        return view('backend.matches.index', compact('matches'));
    }

    public function create()
    {
        // Assuming the creation of a match is based on likes
        $likes = Likes::all();
        return view('backend.matches.create', compact('likes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'mission_id' => 'required|exists:missions,id',
            'match_time' => 'required|date',
        ]);

        Matchs::create($validated);

        return redirect()->route('matches.index')->with('success', 'Match created successfully.');
    }

    public function edit($id)
    {
        $match = Matchs::findOrFail($id);
        return view('backend.matches.edit', compact('match'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
            'mission_id' => 'required|exists:missions,id',
            'match_time' => 'required|date',
        ]);

        $match = Matchs::findOrFail($id);
        $match->update($validated);

        return redirect()->route('matches.index')->with('success', 'Match updated successfully.');
    }

    public function destroy($id)
    {
        $match = Matchs::findOrFail($id);
        $match->delete();

        return redirect()->route('matches.index')->with('success', 'Match deleted successfully.');
    }
}