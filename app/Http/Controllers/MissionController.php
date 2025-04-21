<?php

namespace App\Http\Controllers;


use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Tags;
use App\Models\Preferences;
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

class MissionController extends Controller
{
    // Show all missions
    public function index()
    {
        $missions = Mission::latest()->get();
        return view('backend.missions.index', compact('missions'));
    }

    public function create()
    {
        $recruiters = Recruiter::with('user')->get();
        $benefits = Tags::whereNotNull('name')->get(['name']);
        $experienceLevel = ["0 à 2 ans", "3 à 7 ans", "8 à 15 ans", "16 à 25 ans", "+26 ans"];
        
        return view('backend.missions.create', compact('recruiters', 'benefits', 'experienceLevel'));
    }
    
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'exigences' => 'nullable|string',
            'benefits' => 'nullable|array',
            'experienceLevel' => 'nullable|string',
            'date_debut' => 'required|date',
            'multipleHires' => 'required|boolean',
            'recruiter_id' => 'required|exists:recruiters,id',
        ]);
    
        $recruiter = Recruiter::findOrFail($validatedData['recruiter_id']);
    
        $mission = new Mission();
        $mission->title = $validatedData['title'];
        $mission->description = $validatedData['description'];
        $mission->exigences = $validatedData['exigences'];
        $mission->benefits = isset($validatedData['benefits']) ? json_encode($validatedData['benefits']) : null;
        $mission->experienceLevel = $validatedData['experienceLevel'] ?? null;
        $mission->date_debut = $validatedData['date_debut'];
        $mission->multipleHires = $validatedData['multipleHires'];
        $mission->user_id = $recruiter->user_id;
        $mission->recruiter_id = $recruiter->id;
        $mission->save();
    
        return redirect()->route('missions.index')->with('success', 'Mission created successfully.');
    }
    

    // Show edit form
    public function edit($id)
    {
        $mission = Mission::findOrFail($id);
        $recruiters = Recruiter::with('user')->get();
        $benefits = Tags::whereNotNull('name')->get(['name']);
        $experienceLevel = ["0 à 2 ans", "3 à 7 ans", "8 à 15 ans", "16 à 25 ans", "+26 ans"];
    
        return view('backend.missions.edit', compact('mission', 'recruiters', 'benefits', 'experienceLevel'));
    }
    

    // Update mission
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'exigences' => 'nullable|string',
            'benefits' => 'nullable|array',
            'experienceLevel' => 'nullable|string',
            'date_debut' => 'required|date',
            'multipleHires' => 'required|boolean',
            'recruiter_id' => 'required|exists:recruiters,id',
        ]);
    
        $recruiter = Recruiter::findOrFail($validatedData['recruiter_id']);
        $mission = Mission::findOrFail($id);
    
        $mission->title = $validatedData['title'];
        $mission->description = $validatedData['description'];
        $mission->exigences = $validatedData['exigences'];
        $mission->benefits = isset($validatedData['benefits']) ? json_encode($validatedData['benefits']) : null;
        $mission->experienceLevel = $validatedData['experienceLevel'] ?? null;
        $mission->date_debut = $validatedData['date_debut'];
        $mission->multipleHires = $validatedData['multipleHires'];
        $mission->user_id = $recruiter->user_id;
        $mission->recruiter_id = $recruiter->id;
        $mission->save();
    
        return redirect()->route('missions.index')->with('success', 'Mission updated successfully.');
    }
    

    // Delete mission
    public function destroy($id)
    {
        $mission = Mission::findOrFail($id);
        $mission->delete();

        return redirect()->route('missions.index')->with('success', 'Mission deleted successfully.');
    }
}