<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\likes;
use App\Models\Matchs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line
class MissionController extends Controller
{
    public function deleteMission(int $missionId)
    {
        try {
            Log::info('Authorization Header: ' . request()->header('Authorization'));
    
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
    
            $recruiter = Recruiter::where('user_id', $user->id)->first();
            if (!$recruiter) {
                return response()->json(['message' => 'Recruiter not found.'], 404);
            }
    
            $mission = Mission::where('id', $missionId)
                ->where('user_id', $user->id)
                ->first();
    
            if (!$mission) {
                return response()->json(['message' => 'Mission not found.'], 404);
            }
    
            $mission->delete();
    
            return response()->json(['message' => 'Mission deleted successfully.'], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete mission.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function jobs()
    {
        try {
            $userId = Auth::id(); // Ensure user is authenticated
            if (!$userId) {
                Log::error('Unauthorized access attempt. User ID is missing.');
                return response()->json(['error' => 'Unauthorized'], 401);
            }
    
            // Fetch missions with related recruiter, company, and preferences
            $missions = Mission::with(['recruiter', 'recruiter.company', 'preferences'])
            ->whereNotIn('id', function ($query) use ($userId) {
                // Fetch missions where the user has not liked the mission as a recruiter
                $query->select('mission_id')
                    ->from('likes')
                    ->where('candidate_id', $userId) // Filter by authenticated user
                    ->where('type', 'candidat'); // Ensure the like is from a recruiter
            })
            ->whereNotIn('id', function ($query) use ($userId) {
                // Fetch missions where the user has not matched with the mission
                $query->select('mission_id')
                    ->from('matches')
                    ->where('candidate_id', $userId); // Filter by authenticated user
            })
            ->get();

            $missionsData = $missions->map(function ($mission) use ($userId) {
                // Normalize tags
                $tags = [];
                $preferences = $mission->preferences ? $mission->preferences->toArray() : [];
                if ($preferences['temps_plein'] ?? 0) $tags[] = 'Temps Plein';
                if ($preferences['temps_partiel'] ?? 0) $tags[] = 'Temps Partiel';
                if ($preferences['freelance'] ?? 0) $tags[] = 'Freelance';
                if ($preferences['presencial'] ?? 0) $tags[] = 'Présentiel';
                if ($preferences['hybride'] ?? 0) $tags[] = 'Hybride';
                if ($preferences['a_distance'] ?? 0) $tags[] = 'À Distance';
                if (empty($tags)) $tags = ['Temps Plein', 'Présentiel'];
    
                // Normalize skills
                $skills = json_decode($mission->benefits, true) ?? []; // Decode JSON to array
    
                // Calculate match rate
                $matchRate = $this->calculateMissionMatchRate($mission, $userId);
    
                // Fetch company logo
                $companyImage = $mission->recruiter->company->logo
                    ? env('APP_URL') . 'storage/app/public/' . $mission->recruiter->company->logo
                    : env('APP_URL') . 'storage/storage/app/public/default.png';
    
                return [
                    'id' => $mission->id,
                    'title' => $mission->title,
                    'company' => $mission->recruiter->company->company_name ?? 'Unknown Company',
                    'location' => $mission->recruiter->location ?? 'Unknown Location',
                    'posted' => \Carbon\Carbon::parse($mission->created_at)->diffForHumans(),
                    'tags' => $tags,
                    'skills' => $skills,
                    'mission' => $mission->description ?? 'No description provided.',
                    'image' => $companyImage,
                    'matchRate' => $matchRate,  // Include match rate
                ];
            });
    
            return response()->json([
                'missions' => $missionsData
            ], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            Log::error('Error fetching jobs: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Calculate the match rate for a mission based on the candidate's data and preferences.
     */
    private function calculateMissionMatchRate($mission, $userId)
    {
        // Fetch candidate's skills and experience
        $candidate = Candidat::where('user_id', $userId)->first();
        if (!$candidate) {
            return 0; // If no candidate is found, return 0 match
        }
    
        // Skills matching
        $candidateSkills = Skills::where('user_id', $userId)->get();
        $missionSkills = json_decode($mission->benefits, true) ?? [];
        $skillsMatch = $this->calculateSkillsMatch($candidateSkills, $missionSkills);
    
        // Experience matching
        $candidateExperience = $candidate->experience_time ?? 0;
        $experienceMatch = $this->calculateExperienceMatch($candidateExperience, $mission->experienceLevel);
    
        // Preferences matching
        $preferencesMatch = $this->calculatePreferencesMatch($candidate, $mission);
    
        // Total match rate calculation (weighted average of the individual factors)
        $totalMatch = ($skillsMatch * 0.4) + ($experienceMatch * 0.3) + ($preferencesMatch * 0.3);
    
        return round($totalMatch, 2); // Return match percentage
    }
    
    /**
     * Calculate match for skills between candidate and mission.
     */
    private function calculateSkillsMatch($candidateSkills, $missionSkills)
    {
        $commonSkills = array_intersect($candidateSkills->pluck('name')->toArray(), $missionSkills);
    
        // Calculate percentage of common skills
        return (count($commonSkills) / max(count($missionSkills), 1)) * 100;
    }
    
    /**
     * Calculate experience match between candidate and mission.
     */
    private function calculateExperienceMatch($candidateExperience, $missionExperienceLevel)
    {
        $experienceMapping = [
            "+26 ans" => 5,
            "16 à 25 ans" => 4.5,
            "8 à 15 ans" => 4,
            "3 à 7 ans" => 3,
            "0 à 2 ans" => 1.5,
        ];
    
        // Match candidate's experience level with mission's required experience
        $missionExperienceScore = $experienceMapping[$missionExperienceLevel] ?? 1.5;
        return min($candidateExperience / $missionExperienceScore, 1) * 100;
    }
    
    /**
     * Calculate preferences match between candidate and mission.
     */
    private function calculatePreferencesMatch($candidate, $mission)
    {
        $candidatePreferences = [
            'temps_plein' => $candidate->preferences['temps_plein'] ?? false,
            'temps_partiel' => $candidate->preferences['temps_partiel'] ?? false,
            'freelance' => $candidate->preferences['freelance'] ?? false,
            'presencial' => $candidate->preferences['presencial'] ?? false,
            'hybride' => $candidate->preferences['hybride'] ?? false,
            'a_distance' => $candidate->preferences['a_distance'] ?? false,
        ];
    
        $missionPreferences = json_decode($mission->preferences, true);
    
        // Compare preferences
        $matches = 0;
        foreach ($candidatePreferences as $key => $value) {
            if ($missionPreferences[$key] ?? false === $value) {
                $matches++;
            }
        }
    
        return ($matches / max(count($candidatePreferences), 1)) * 100;
    }
    

public function _parseArray($input)
{
    if (is_string($input) && !empty($input)) {
        // Convert comma-separated strings to flat arrays
        return array_map('trim', explode(',', $input));
    }

    if (is_array($input)) {
        // Flatten nested arrays into a single flat array
        return array_merge(...array_map(function($item) {
            return is_array($item) ? $item : [$item];
        }, $input));
    }

    return [];
}

    public function showbyid(int $missionId)
    {
        $userId = Auth::id(); // Get the authenticated user ID

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Fetch the experience that belongs to the user and matches the given ID
        $mission = Mission::where('user_id', $userId)
            ->where('id', $missionId)
            ->first();

        if (!$mission) {
            return response()->json(['message' => 'mission not found for this user.'], 404);
        }

        return response()->json($mission);
    }


    public function Missionshow()
    {
        // Ensure the user is authenticated
        $userId = Auth::id(); // Get the ID of the currently authenticated user

        if (!$userId) {
            Log::error('Unauthorized access attempt. User ID is missing.');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $mission = Mission::where('user_id', $userId)->get();

            if ($mission->isEmpty()) {
                return response()->json(['message' => 'No mission found for the authenticated user.']);
            }

            return response()->json($mission);

        } catch (\Exception $e) {
            Log::error('Error fetching missions: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load mission data.'], 500);
        }
    }


    public function AddMission(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:250',
            'exigences' => 'required|string|max:255',
            'benefits' => 'nullable|array',
            'experienceLevel' => 'nullable|string|max:50',
            'date_debut' => 'required|date',
            'multipleHires' => 'required|boolean',
        ]);
        

        try {
            // Log the request header
            Log::info('Authorization Header: ' . $request->header('Authorization'));

            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Find recruiter based on user_id
            $recruiter = Recruiter::where('user_id', $user->id)->first();
            if (!$recruiter) {
                return response()->json(['message' => 'Recruiter not found.'], 404);
            }

            // Create a new mission
            $mission = new Mission();
            $mission->title = $validatedData['title'];
            $mission->description = $validatedData['description'];
            $mission->exigences = $validatedData['exigences'];
            $mission->benefits = isset($validatedData['benefits']) 
                        ? json_encode($validatedData['benefits']) 
                        : null;
            $mission->experienceLevel = $validatedData['experienceLevel'] ?? null;
            $mission->date_debut = $validatedData['date_debut'];
            $mission->multipleHires = $validatedData['multipleHires'];
            $mission->user_id = $request->user()->id; // Assuming authentication is used
            $mission->recruiter_id = $recruiter->id;
            $mission->save();
            
            
            $user->experienceormission = 1;
            $user->save();
            
            return response()->json([
                'message' => 'Mission added successfully.',
                'mission' => $mission,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add mission.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }




    public function EditMission(Request $request, int $missionId)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:250',
            'exigences' => 'required|string|max:255',
            'benefits' => 'nullable|array',
            'experienceLevel' => 'nullable|string|max:50',
            'date_debut' => 'required|date',
            'multipleHires' => 'required|boolean',
        ]);
        

        try {
            // Log the request header
            Log::info('Authorization Header: ' . $request->header('Authorization'));

            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Find recruiter based on user_id
            $recruiter = Recruiter::where('user_id', $user->id)->first();
            if (!$recruiter) {
                return response()->json(['message' => 'Recruiter not found.'], 404);
            }


            // Find the existing experience by ID and user ID
            $mission = Mission::where('id', $missionId)
            ->where('user_id', $user->id)
            ->first();


            if (!$mission) {
                return response()->json(['message' => 'mission not found.'], 404);
            }
    
            // Create a new mission
            
            $mission->title = $validatedData['title'];
            $mission->description = $validatedData['description'];
            $mission->exigences = $validatedData['exigences'];
            $mission->benefits = is_array($validatedData['benefits']) 
            ? json_encode($validatedData['benefits'], JSON_UNESCAPED_UNICODE) 
            : null;

            $mission->experienceLevel = $validatedData['experienceLevel'] ?? null;
            $mission->date_debut = $validatedData['date_debut'];
            $mission->multipleHires = $validatedData['multipleHires'];
            $mission->user_id = $request->user()->id; // Assuming authentication is used
            $mission->recruiter_id = $recruiter->id;
            $mission->save();
            
            
            $user->experienceormission = 1;
            $user->save();
            
            return response()->json([
                'message' => 'Mission updated successfully.',
                'mission' => $mission,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to updated mission.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
