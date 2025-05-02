<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Preferences;
use App\Models\Skills;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;  // Add this line
use Illuminate\Support\Facades\Auth; 

class RecruiterController extends Controller
{
    

    public function Rupdateswipnumber(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) return response()->json(['error' => 'Unauthorized'], 401);

            $user = User::find($userId);
            if (!$user) return response()->json(['error' => 'User not found'], 404);

            $recruiter = Recruiter::where('user_id', $userId)->first();
            if (!$recruiter) return response()->json(['error' => 'Recruiter not found'], 404);

            $plans = [
                'acces_limite' => 'swipes_acces_limite',
                'basic' => 'swipes_acces_basic',
                'premium' => 'swipes_acces_premium',
            ];

            if (!isset($plans[$recruiter->plan])) {
                return response()->json(['error' => 'Invalid plan type'], 400);
            }

            $fieldToUpdate = $plans[$recruiter->plan];
            $recruiter->$fieldToUpdate = $request->input('remaining_swipes');
            $recruiter->save();

            return response()->json(['message' => 'Swipe count updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error', 'details' => $e->getMessage()], 500);
        }
    }

    public function getRecruiterPLAN(Request $request)
    {
            try {
                // Get the authenticated user's ID
                $userId = Auth::id();
                if (!$userId) {
                    return response()->json(['error' => 'Unauthorized'], 401); // Debug unauthorized access
                }

                // Fetch User
                $user = User::find($userId);
                if (!$user) {
                    return response()->json(['error' => 'User not found'], 404);
                }

                // Fetch Recruiter details
                $recruiter = Recruiter::where('user_id', $userId)->first();
                if (!$recruiter) {
                    return response()->json(['error' => 'Recruiter not found'], 404);
                }

                // Define the plan attributes dynamically
                $plans = [
                    'acces_limite' => ['messages_directs' => 'messages_directs_acces_limite', 'swipes' => 'swipes_acces_limite'],
                    'basic'        => ['messages_directs' => 'messages_directs_basic', 'swipes' => 'swipes_acces_basic'],
                    'premium'      => ['messages_directs' => 'messages_directs_premium', 'swipes' => 'swipes_acces_premium'],
                ];

                // Check if the plan exists
                if (!isset($plans[$recruiter->plan])) {
                    return response()->json(['error' => 'Invalid plan type'], 400);
                }

                // Dynamically build response
                $planData = $plans[$recruiter->plan];

                $response = [
                    'plan' => $recruiter->plan,
                    'messages_directs' => (int)$recruiter->{$planData['messages_directs']},
                    'swipes' => (int)$recruiter->{$planData['swipes']},
                ];

                return response()->json($response, 200);

            } catch (\Exception $e) {
                // Log the exception
                Log::error("Error in getRecruiterPLAN: " . $e->getMessage());
                
                return response()->json(['error' => 'Server Error', 'message' => $e->getMessage()], 500);
            }
    }

    

        public function getRecruiterData(Request $request)
        {
            try {
                // In RecruiterController's getRecruiterData method
                $userId = Auth::id();
                if (!$userId) {
                    return response()->json(['error' => 'Unauthorized'], 401); // Debug unauthorized access
                }
        
                $user = User::find($userId);
        
                // Fetch Recruiter details
                $recruiter = Recruiter::where('user_id', $userId)->first();
        
                if (!$recruiter) {
                    return response()->json(['error' => 'Recruiter not found'], 404);
                }
        
                // Fetch companies associated with the recruiter
                $company = $recruiter->company;
        
                // Fetch candidate preferences
                $preferences = Preferences::where('user_id', $userId)->first();
                        // Fetch candidate preferences as a list
                $preferencess = Preferences::where('user_id', $userId)->get();

                // Fetch skills categorized by their type
                $skills = [
                    'Compétences Techniques' => Skills::where('user_id', $userId)
                                                        ->where('category', 'Competences_Techniques')
                                                        ->get(['name', 'level', 'category', 'mission_id']),
                    'Comportement' => Skills::where('user_id', $userId)
                                            ->where('category', 'Comportement')
                                            ->get(['name', 'level', 'category', 'mission_id']),
                    'Compétences Psycho-Socio' => Skills::where('user_id', $userId)
                                                        ->where('category', 'Competences_Psycho_Socio')
                                                        ->get(['name', 'level', 'category', 'mission_id']),
                    'Compétences Linguistiques' => Skills::where('user_id', $userId)
                                                        ->where('category', 'Competences_Linguistiques')
                                                        ->get(['name', 'level', 'category', 'mission_id']),
                ];
        
                return response()->json([
                    'user' => $user,
                    'recruiter' => $recruiter,
                    'company' => $company,
                    'preferences' => $preferences,
                    'preferencess' => $preferencess,
                    'skills' => $skills, // Add skills data to the response
                ]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        
    


    public function createGeneral(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'registration_date' => 'required|date',
            'industrie' => 'required|string|max:255',
            'type_company' => 'required|string|max:255',
            'ice' => 'required|string|max:50',
            'social_media' => 'required|json',
        ]);

        // Log the authorization header for debugging
        Log::info('Authorization Header: ' . $request->header('Authorization'));

        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Find the recruiter's record for the authenticated user
        $recruiter = Recruiter::where('user_id', $user->id)->first();

        if (!$recruiter) {
            return response()->json(['message' => 'Recruiter profile not found.'], 404);
        }

        // Update the recruiter's details
        $recruiter->location = $validated['location'];
        $recruiter->registration_date = $validated['registration_date'];
        $recruiter->industrie = $validated['industrie'];
        $recruiter->type_company = $validated['type_company'];
        $recruiter->ice = $validated['ice'];
        $recruiter->social_media = $validated['social_media'];
        $recruiter->last_login = now(); // Update last login time

        // Save the updated recruiter record
        $recruiter->save();

        $user->descriptionorgeneral = 1;
        $user->save();

        // Return success response
        return response()->json(['message' => 'Recruiter profile updated successfully.'], 200);
    }

    
}
