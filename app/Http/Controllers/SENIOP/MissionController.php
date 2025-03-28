<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line
class MissionController extends Controller
{

            public function jobs()
        {
            try {
                $userId = Auth::id(); // Ensure user is authenticated
                if (!$userId) {
                    Log::error('Unauthorized access attempt. User ID is missing.');
                    return response()->json(['error' => 'Unauthorized'], 401);
                }

                // Fetch missions with related recruiter, company, and preferences
                $missions = Mission::with(['recruiter', 'recruiter.company', 'preferences'])->get();
                $missionsData = $missions->map(function ($mission) {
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

                    $companyImage = $mission->recruiter->company->logo
                    ? env('APP_URL').'storage/app/public/'. $mission->recruiter->company->logo
                    : env('APP_URL').'storage/storage/app/public/default.png';
                

                    return [
                        'id' => $mission->id,
                        'title' => $mission->title,
                        'company' => $mission->recruiter->company->company_name ?? 'Unknown Company',
                        'location' => $mission->recruiter->location ?? 'Unknown Location',
                        'posted' => \Carbon\Carbon::parse($mission->created_at)->diffForHumans(),
                        'tags' => $tags, // Normalized flat array
                        'skills' => $skills, // Flattened array from JSON
                        'mission' => $mission->description ?? 'No description provided.',
                        'image' => $companyImage,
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
