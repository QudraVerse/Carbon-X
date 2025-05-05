<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // Add this line to import the Validator facade
use App\Models\User;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\likes;
use App\Models\Matchs;
use App\Models\Experiencecandidates;
use App\Models\Mission;
use App\Models\Tags;
use App\Models\Industry;
use App\Models\Citys;
use App\Models\Recruiter;
use App\Models\Companies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line
use Illuminate\Support\Facades\Response;

class CandidatController extends Controller
{
    
    public function export(Request $request)
    {
        $query = Candidat::with('user');
    
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%$search%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%$search%");
                  });
        }
    
        $candidates = $query->get();
    
        $csvHeader = ['ID', 'User Name', 'Title', 'Location', 'Experience'];
        $csvData = $candidates->map(function ($candidate) {
            return [
                $candidate->id,
                $candidate->user->name ?? 'N/A',
                $candidate->title,
                $candidate->location,
                $candidate->experience_time,
            ];
        });
    
        $filename = 'candidates_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
    
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $csvHeader);
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
    
        return Response::make($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ]);
    }
    public function index(Request $request)
    {
        $query = Candidat::with('user');
    
        // Search by candidate's title or user name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%$search%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%$search%");
                  });
        }
    
        $candidates = $query->paginate($request->input('per_page', 10));
    
        return view('backend.candidates.index', compact('candidates'));
    }
    
    
    public function create()
    {
        $tags = Industry::whereNotNull('name')->get(['name']);
        $citys = Citys::whereNotNull('name')->get(['name']);
        return view('backend.candidates.create', compact('tags','citys'));
    }

    public function store(Request $request)
    {
        // ✅ Step 1: Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'premium' => 'nullable|integer|in:0,1',
            'title' => 'nullable|string|max:255',
            'date_of_Birth' => 'nullable|date',
            'about' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'CIN' => 'nullable|string|max:100',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:4096',
        ]);
    
        // ✅ Step 2: Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'accountType' => $request->accountType ?? 'candidat',
            'register' => $request->register ?? 1,
            'mobile' => $request->mobile ?? 1,
            'introduction' => $request->introduction ?? 1,
            'descriptionorgeneral' => $request->descriptionorgeneral ?? 1,
            'experienceormission' => $request->experienceormission ?? 0,
            'addPreferences' => $request->addPreferences ?? 0,
            'verification' => $request->verification ?? 0,
            'premium' => $request->premium ?? 0,
        ]);
    
        // ✅ Step 3: Create the candidate
        $candidate = new Candidat([
            'user_id' => $user->id,
            'title' => $request->title,
            'date_of_Birth' => $request->date_of_Birth,
            'about' => $request->about,
            'phone_number' => $user->phone_number,
            'status' => 'Active',
            'registration_date' => now(),
            'location' => $request->location,
            'CIN' => $request->CIN,
            'last_login' => null,
        ]);
    
        // ✅ Upload profile photo if available
        if ($request->hasFile('profile_photo')) {
            $filePath = $request->file('profile_photo')->store('profile_photos', 'public');
            $candidate->profile_photo = $filePath;
        }
    
        $candidate->save();
    
        // ✅ Handle CV upload (optional)
        if ($request->hasFile('cv_file')) {
            try {
                $filePath = $request->file('cv_file')->store('cvs', 'public');
    
                $existingCvPaths = json_decode($candidate->cv_path, true) ?? [];
                $existingCvPaths[] = $filePath;
    
                $candidate->cv_path = json_encode($existingCvPaths);
                $candidate->save();
    
                $user->verification = 1;
                $user->save();
            } catch (\Exception $e) {
                Log::error('Error uploading CV: ' . $e->getMessage());
                // Optional: flash error or continue silently
            }
        }
    
        return redirect()->route('candidates.index')->with('success', 'Candidate and user created successfully.');
    }
    

    public function edit($id)
    {
        // Find the candidate and the associated user
        $candidate = Candidat::findOrFail($id);
        $tags = Industry::whereNotNull('name')->get(['name']);
        $citys = Citys::whereNotNull('name')->get(['name']);
    
        return view('backend.candidates.edit', compact('candidate', 'tags', 'citys'));
    }
    

    public function update(Request $request, $id)
    {
        // Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'premium' => 'nullable|integer|in:0,1',
            'title' => 'nullable|string|max:255',
            'date_of_Birth' => 'nullable|date',
            'about' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'CIN' => 'nullable|string|max:100',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:4096',
        ]);

        // Find the candidate and user to update
        $candidate = Candidat::findOrFail($id);
        $user = $candidate->user;

        // Update user details
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'phone_number' => $request->phone_number,
            'premium' => $request->premium ?? $user->premium,
        ]);

        // Update candidate details
        $candidate->update([
            'title' => $request->title,
            'date_of_Birth' => $request->date_of_Birth,
            'about' => $request->about,
            'location' => $request->location,
            'CIN' => $request->CIN,
        ]);

        // Handle profile photo update
        if ($request->hasFile('profile_photo')) {
            $filePath = $request->file('profile_photo')->store('profile_photos', 'public');
            $candidate->profile_photo = $filePath;
        }

        // Handle CV file update (optional)
        if ($request->hasFile('cv_file')) {
            try {
                $filePath = $request->file('cv_file')->store('cvs', 'public');

                $existingCvPaths = json_decode($candidate->cv_path, true) ?? [];
                $existingCvPaths[] = $filePath;

                $candidate->cv_path = json_encode($existingCvPaths);
                $candidate->save();
            } catch (\Exception $e) {
                Log::error('Error uploading CV: ' . $e->getMessage());
            }
        }

        return redirect()->route('candidates.index')->with('success', 'Candidate and user updated successfully.');
    }

    public function destroy($id)
    {
        // Find the candidate by ID
        $candidate = Candidat::findOrFail($id);
    
        // Assuming each candidate has a related user, we will delete the user as well
        if ($candidate->user) {
            $candidate->user->delete();
        }
    
        // Delete the candidate
        $candidate->delete();
    
        // Redirect with success message
        return redirect()->route('candidates.index')->with('success', 'Candidate and associated user deleted successfully.');
    }
    
    
}
