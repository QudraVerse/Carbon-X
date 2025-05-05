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
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;


class MissionController extends Controller
{


    public function export(Request $request)
    {
        $query = Mission::query()->with(['recruiter.user', 'recruiter.company']);
    
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%$search%")
                  ->orWhere('description', 'LIKE', "%$search%");
            });
        }
    
        $missions = $query->get();
    
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="missions_export.csv"',
        ];
    
        $columns = ['ID', 'Title', 'Description', 'Recruiter Name', 'Company Name', 'Start Date', 'Multiple Hires'];
    
        $callback = function () use ($missions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
    
            foreach ($missions as $mission) {
                fputcsv($file, [
                    $mission->id,
                    $mission->title,
                    Str::limit(strip_tags($mission->description), 50),
                    optional(optional($mission->recruiter)->user)->name ?? 'No Recruiter',
                    optional(optional($mission->recruiter)->company)->company_name ?? 'No Company',
                    $mission->date_debut,
                    $mission->multipleHires ? 'Yes' : 'No',
                ]);
            }
    
            fclose($file);
        };
    
        return Response::stream($callback, 200, $headers);
    }

    // Show all missions
    public function index(Request $request)
    {
        $query = Mission::with(['recruiter.user', 'recruiter.company'])->latest();
    
        // Search by title or description
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
    
        $perPage = $request->input('per_page', 10); // default 10
        $missions = $query->paginate($perPage);
    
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