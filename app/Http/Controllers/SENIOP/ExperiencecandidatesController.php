<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Candidat;
use App\Models\Experiencecandidates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class ExperiencecandidatesController extends Controller
{

    public function show()
    {
        // Ensure the user is authenticated
        $userId = Auth::id(); // Get the ID of the currently authenticated user

        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $experiences = Experiencecandidates::where('user_id', $userId)->get();

        if ($experiences->isEmpty()) {
            return response()->json(['message' => 'No experiences found for the authenticated user.']);
        }

        return response()->json($experiences);
    }

    public function showbyid(int $experienceId)
    {
        $userId = Auth::id(); // Get the authenticated user ID
    
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    
        // Fetch the experience that belongs to the user and matches the given ID
        $experience = Experiencecandidates::where('user_id', $userId)
            ->where('id', $experienceId)
            ->first();
    
        if (!$experience) {
            return response()->json(['message' => 'Experience not found for this user.'], 404);
        }
    
        return response()->json($experience);
    }
    

    public function addExperience(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string|max:250',
            'entreprise' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'still_working' => 'required|boolean', // Ensure the field is always included
        ]);
    
        try {
            // Log the request header
            Log::info('Authorization Header: ' . $request->header('Authorization'));
            
            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
    
            // Create a new experience
            $experience = new Experiencecandidates();
            $experience->user_id = $user->id; // Assuming a foreign key to the user
            $experience->title = $validatedData['titre'];
            $experience->description = $validatedData['description'];
            $experience->entreprise = $validatedData['entreprise'];
            $experience->date_debut = $validatedData['date_debut'];
            $experience->still_in_job = $validatedData['still_working']; // Directly use the boolean value
    
            // Set date_fin only if still_in_job is false
            if (!$experience->still_in_job) {
                $experience->date_fin = $validatedData['date_fin'];
            } else {
                $experience->date_fin = null; // Ensure date_fin is null for "still in job"
            }
    
            $experience->save();
            
            $user->experienceormission = 1;
            $user->save();
            
            return response()->json([
                'message' => 'Experience added successfully.',
                'experience' => $experience,
            ], 201);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add experience.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function EditExperience(Request $request, int $experienceId)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string|max:250',
            'entreprise' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'still_working' => 'required|boolean', // Ensure the field is always included
        ]);
    
        try {
            // Log the request header
            Log::info('Authorization Header: ' . $request->header('Authorization'));
            
            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
             // Find the existing experience by ID and user ID
             $experience = Experiencecandidates::where('id', $experienceId)
             ->where('user_id', $user->id)
             ->first();
         

              if (!$experience) {
                return response()->json(['message' => 'Experience not found.'], 404);
            }
    
            // Update fields
            $experience->user_id = $user->id; // Assuming a foreign key to the user
            $experience->title = $validatedData['titre'];
            $experience->description = $validatedData['description'];
            $experience->entreprise = $validatedData['entreprise'];
            $experience->date_debut = $validatedData['date_debut'];
            $experience->still_in_job = $validatedData['still_working']; // Directly use the boolean value
    
            // Set date_fin only if still_in_job is false
            if (!$experience->still_in_job) {
                $experience->date_fin = $validatedData['date_fin'];
            } else {
                $experience->date_fin = null; // Ensure date_fin is null for "still in job"
            }
    
            $experience->save();
            
            $user->experienceormission = 1;
            $user->save();
            
            return response()->json([
                'message' => 'Experience updated successfully.',
                'experience' => $experience,
            ], 200);            
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add experience.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function DeleteExperience(int $experienceId)
    {
        try {
            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
    
            // Find the experience by ID and user ID
            $experience = Experiencecandidates::where('id', $experienceId)
                ->where('user_id', $user->id)
                ->first();
    
            if (!$experience) {
                return response()->json(['message' => 'Experience not found.'], 404);
            }
    
            // Delete the experience
            $experience->delete();
    
            return response()->json(['message' => 'Experience deleted successfully.'], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete experience.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
}    