<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\Experiencecandidates;
use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Recruiter;
use App\Models\Companies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class CandidatController extends Controller
{
    public function missionforyou()
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
    
            $user = User::find($userId);
            $candidate = Candidat::where('user_id', $userId)->first();
            $experiences = Experiencecandidates::where('user_id', $userId)->get();
            $preferences = Preferences::where('user_id', $userId)->first();
            $skills = Skills::where('user_id', $userId)->get(['name', 'level', 'category']);
    
            // Fetch missions that match candidate preferences
            $missions = Mission::with([
                'recruiter',
                'recruiter.company',
                'preferences',
                'skills'
            ])
            ->when($preferences, function ($query) use ($preferences) {
                $query->whereHas('preferences', function ($q) use ($preferences) {
                    $q->where('temps_plein', $preferences->temps_plein)
                      ->orWhere('temps_partiel', $preferences->temps_partiel)
                      ->orWhere('freelance', $preferences->freelance)
                      ->orWhere('presencial', $preferences->presencial)
                      ->orWhere('hybride', $preferences->hybride)
                      ->orWhere('a_distance', $preferences->a_distance)
                      ->orWhere('preavis', $preferences->preavis);
                });
            })
            ->get();
    
            $matchingMissions = [];
            foreach ($missions as $mission) {
                $missionSkills = $mission->skills ? $mission->skills->pluck('name')->toArray() : [];
                $candidateSkills = $skills ? $skills->pluck('name')->toArray() : [];
                $matchingSkills = array_intersect($missionSkills, $candidateSkills);
    
                $missionPreferences = $mission->preferences ?: (object) [];
                $candidatePreferences = $preferences ?: (object) [];
    
                // Compare Preferences
                $preferenceMatch = (
                    ($candidatePreferences->temps_plein ?? false) == ($missionPreferences->temps_plein ?? false) ||
                    ($candidatePreferences->temps_partiel ?? false) == ($missionPreferences->temps_partiel ?? false) ||
                    ($candidatePreferences->freelance ?? false) == ($missionPreferences->freelance ?? false) ||
                    ($candidatePreferences->presencial ?? false) == ($missionPreferences->presencial ?? false) ||
                    ($candidatePreferences->hybride ?? false) == ($missionPreferences->hybride ?? false) ||
                    ($candidatePreferences->a_distance ?? false) == ($missionPreferences->a_distance ?? false) ||
                    ($candidatePreferences->preavis ?? '') == ($missionPreferences->preavis ?? '')
                );
    
                // Ensure no division by zero
                $totalSkills = max(count($missionSkills), 1);
                $matchPercentage = (count($matchingSkills) / $totalSkills) * 100;
    
                if ($matchPercentage >= 90 || $preferenceMatch) { 
                    $matchingMissions[] = [
                        "title" => $mission->title,
                        "company" => optional($mission->recruiter->company)->company_name,
                        "from" => $mission->date_debut,
                        "to" => $mission->date_debut,
                        "description" => $mission->description,
                        "skills" => $matchingSkills,
                        "premium" => !empty($user->premium) && $user->premium == 1,
                    ];
                }
            }
    
            return response()->json($matchingMissions);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

            public function ProfilCondi()
            {
                try {
                    $userId = Auth::id();
                    if (!$userId) {
                        return response()->json(['error' => 'Unauthorized'], 401);
                    }
            
                    // Fetch user details
                    $user = User::find($userId);
                    if (!$user) {
                        return response()->json(['error' => 'User not found'], 404);
                    }
            
                    // Fetch candidate details
                    $candidate = Candidat::where('user_id', $userId)->first();
                    if (!$candidate) {
                        return response()->json(['error' => 'Candidate profile not found'], 404);
                    }
            
                    // Fetch candidate experiences
                    $experiences = Experiencecandidates::where('user_id', $userId)->get();
            
                    // Fetch candidate preferences
                    $preferences = Preferences::where('user_id', $userId)->first();
            
                    // Fetch candidate skills correctly
                    $skills = [
                        'Compétences Techniques' => Skills::where('user_id', $userId)->where('category', 'Competences_Techniques')->get(['name', 'level', 'category']),
                        'Comportement' => Skills::where('user_id', $userId)->where('category', 'Comportement')->get(['name', 'level', 'category']),
                        'Compétences Psycho-Socio' => Skills::where('user_id', $userId)->where('category', 'Competences_Psycho_Socio')->get(['name', 'level', 'category']),
                        'Compétences Linguistiques' => Skills::where('user_id', $userId)->where('category', 'Competences_Linguistiques')->get(['name', 'level', 'category']),
                    ];
                    // Calculate age
                    $dob = new \DateTime($candidate->date_of_birth);  // Ensure this field exists
                    $age = $dob->diff(new \DateTime())->y;
            
                    // Format experience details
                    $missions = $experiences->map(function ($experience) use ($user) {
                        return [
                            'title' => $experience->title,
                            'company' => $experience->entreprise,
                            'from' => $experience->date_debut,
                            'to' => $experience->date_fin,
                            'description' => $experience->description,
                            'premium' => $user->premium == 1 ? true : false,
                            
                        ];
                    });
            
                    // Build response
                    return response()->json([
                        'name' => $user->name,
                        'age' => $age,
                        'experienceTitle' => $candidate->title,
                        'currentPlan' => $user->premium == 0 ? 'Plan Gratuit' : 'Premium+',
                        'upgradePlan' => $user->premium == 1 ? 'Premium+' : 'Upgrade to Premium+',
                        'description' => $candidate->description,
                        'missions' => $missions,
                        'skills' => $skills, // This will now return ["HTML", "Java", "Kotlin", ...]
                        'preferences' => [
                            'typesEmploi' => [
                                ['label' => 'Temps plein', 'checked' => $preferences->temps_plein ? true : false],
                                ['label' => 'Temps partiel', 'checked' => $preferences->temps_partiel ? true : false],
                                ['label' => 'Freelance', 'checked' => $preferences->freelance ? true : false],
                            ],
                            'modesTravail' => [
                                ['label' => 'Présentiel', 'checked' => $preferences->presencial ? true : false],
                                ['label' => 'Hybride', 'checked' => $preferences->hybride ? true : false],
                                ['label' => 'À distance', 'checked' => $preferences->a_distance ? true : false],
                            ],
                            'commencerImmediatement' => $preferences->commencer_immediatement ? 'Oui' : 'Non',
                            'preavis' => $preferences->preavis ? $preferences->preavis : 'Non',
                        ]
                    ]);
            
                } catch (\Exception $e) {
                    return response()->json(['error' => $e->getMessage()], 500);
                }
            }
            
    
    public function CandidatesData(int $missionId)
    {
        try {
            $userId = Auth::id(); // Ensure user is authenticated
            if (!$userId) {
                Log::error('Unauthorized access attempt. User ID is missing.');
                return response()->json(['error' => 'Unauthorized'], 401);
            }
    
            // Fetch recruiter missions based on the logged-in user
            $missions = \App\Models\Mission::whereHas('recruiter', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->pluck('title')->toArray(); // Get all mission titles as an array
    
            // Fetch all candidates with related user data
            $candidates = Candidat::with('user')->get();
    
            // Prepare the response data
            $candidatesData = $candidates->map(function ($candidate) use ($missions) {
                $user = $candidate->user; // Access the related user data
                $skills = Skills::where('user_id', $candidate->user_id)->pluck('name')->toArray(); // Convert to an array of strings
    
                // Ensure the skills arrays are cast to strings if necessary
                $highlightedSkills = array_map('strval', array_slice($skills, 0, 4)); // Take first 4 items
                $normalSkills = array_map('strval', array_slice($skills, 4)); // Take items from index 4 onwards
    
                // Provide default values if skills arrays are empty
                if (empty($highlightedSkills)) {
                    $highlightedSkills = ['Photoshop', 'Figma', 'UX Design', 'UI Design'];
                }
                if (empty($normalSkills)) {
                    $normalSkills = ['HTML', 'CSS'];
                }
    
                $candidateImage = $candidate->profile_photo
                    ? env('APP_URL').'storage/app/public/'. $candidate->profile_photo
                    : env('APP_URL').'storage/storage/app/public/default.png';
    
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $candidate->title ?? 'Unknown Role',
                    'experience' => $candidate->experience_time ?? 0,
                    'location' => $candidate->location ?? 'Unknown Location',
                    'mission' => $candidate->title ?? 'No Mission Specified',
                    'allMissions' => $missions, // Use dynamic missions from recruiter
                    'titles' => ['Expérience', 'Psychologique', 'Fonctionnels', 'Comportements', 'Langues'], // Static
                    'candidatePoints' => [4.0, 3.5, 3.0, 4.5, 2.5], // Static placeholder
                    'jobPoints' => [5.0, 4.0, 3.5, 4.0, 3.0], // Static placeholder
                    'description' => $candidate->description ?? 'No description provided.',
                    'highlightedSkills' => $highlightedSkills,
                    'normalSkills' => $normalSkills,
                    'matchRate' => 75, // Static placeholder
                    'image' => $candidateImage,
                ];
            });
    
            return response()->json([
                'candidatesData' => $candidatesData
            ], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            Log::error('Error fetching candidates: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    

    /*
    'id' => $user->id,
    'name' => $user->name,
    'role' => $candidate->title ?? 'Unknown Role',
    'experience' => $candidate->experience_time ?? 0,
    'location' => $candidate->location ?? 'Unknown Location',
    'mission' => $candidate->title ?? 'No Mission Specified',
    'allMissions' => ['Graphic Designer', 'UI/UX Designer', 'Illustrator'], // Static placeholder for now
    'titles' => ['Expérience', 'Psychologique', 'Fonctionnels', 'Comportements', 'Langues'], // Static
    'candidatePoints' => [4.0, 3.5, 3.0, 4.5, 2.5], // Static placeholder, you can adjust based on your logic
    'jobPoints' => [5.0, 4.0, 3.5, 4.0, 3.0], // Static placeholder, you can adjust based on your logic
    'description' => $candidate->description ?? 'No description provided.',
    'highlightedSkills' => ['Graphic Designer', 'UI/UX Designer', 'Illustrator'], // Use default if empty
    'normalSkills' => ['Graphic Designer', 'UI/UX Designer', 'Illustrator'], // Use default if empty
    'matchRate' => 75, // Static placeholder, can adjust based on your logic
    'image' => $candidateImage,*/



    function calculateCompatibility($candidate, $mission) {
        $score = 0;
        $totalWeight = 0;
    
        // 1. Skills Compatibility
        $skillsWeight = 30; // Weight for skills
        $skillsMatchScore = calculateSkillsCompatibility($candidate['skills'], $mission['skills']);
        $score += $skillsMatchScore * $skillsWeight;
        $totalWeight += $skillsWeight;
    
        // 2. Preferences Compatibility
        $preferencesWeight = 20; // Weight for preferences
        $preferencesMatchScore = calculatePreferencesCompatibility($candidate['preferences'], $mission['tags']);
        $score += $preferencesMatchScore * $preferencesWeight;
        $totalWeight += $preferencesWeight;
    
        // 3. Title Compatibility
        $titleWeight = 10; // Weight for title
        $titleMatchScore = calculateTitleCompatibility($candidate['title'], $mission['title']);
        $score += $titleMatchScore * $titleWeight;
        $totalWeight += $titleWeight;
    
        // 4. Tags Compatibility
        $tagsWeight = 10; // Weight for tags
        $tagsMatchScore = calculateTagsCompatibility($candidate['tags'], $mission['tags']);
        $score += $tagsMatchScore * $tagsWeight;
        $totalWeight += $tagsWeight;
    
        // 5. Location Compatibility
        $locationWeight = 20; // Weight for location
        $locationMatchScore = calculateLocationCompatibility($candidate['location'], $mission['location']);
        $score += $locationMatchScore * $locationWeight;
        $totalWeight += $locationWeight;
    
        // 6. Price Compatibility
        $priceWeight = 10; // Weight for price
        $priceMatchScore = calculatePriceCompatibility($candidate['price_range'], $mission['price_range']);
        $score += $priceMatchScore * $priceWeight;
        $totalWeight += $priceWeight;
    
        // Final Compatibility Score
        $compatibilityPercentage = ($score / $totalWeight) * 100;
        return $compatibilityPercentage;
    }
    
    function calculateSkillsCompatibility($candidateSkills, $missionSkills) {
        $matchCount = 0;
        $totalCount = count($missionSkills);
    
        foreach ($missionSkills as $missionSkill) {
            foreach ($candidateSkills as $candidateSkill) {
                if ($missionSkill['text'] === $candidateSkill['text'] && $candidateSkill['level'] >= $missionSkill['level']) {
                    $matchCount++;
                    break;
                }
            }
        }
    
        return $totalCount > 0 ? $matchCount / $totalCount : 0;
    }
    
    function calculatePreferencesCompatibility($candidatePreferences, $missionTags) {
        $matches = array_intersect($candidatePreferences, $missionTags);
        return count($missionTags) > 0 ? count($matches) / count($missionTags) : 0;
    }
    
    function calculateTitleCompatibility($candidateTitle, $missionTitle) {
        similar_text($candidateTitle, $missionTitle, $percent);
        return $percent / 100;
    }
    
    function calculateTagsCompatibility($candidateTags, $missionTags) {
        $matches = array_intersect($candidateTags, $missionTags);
        return count($missionTags) > 0 ? count($matches) / count($missionTags) : 0;
    }
    
    function calculateLocationCompatibility($candidateLocation, $missionLocation) {
        similar_text($candidateLocation, $missionLocation, $percent);
        return $percent / 100;
    }
    
    function calculatePriceCompatibility($candidatePriceRange, $missionPriceRange) {
        // Assuming price range is an array ['min' => value, 'max' => value]
        if ($candidatePriceRange['min'] <= $missionPriceRange['max'] && $candidatePriceRange['max'] >= $missionPriceRange['min']) {
            return 1; // Full match
        }
        return 0; // No match
    }





    public function getCandidateData(Request $request)
    {
        
        try {
           // In CandidateController's getCandidateData method
                $userId = Auth::id();
                if (!$userId) {
                    return response()->json(['error' => 'Unauthorized'], 401); // Debug unauthorized access
                }

            $user = User::find($userId);
    
            // Fetch candidate details
            $candidate = Candidat::where('user_id', $userId)->first();
            
            // Fetch candidate experiences
            $experiences = Experiencecandidates::where('user_id', $userId)->get();
    
            // Fetch candidate preferences
            $preferences = Preferences::where('user_id', $userId)->first();
    
            // Fetch candidate skills by categories
            // Fetch candidate skills by categories
            $skills = [
                'Compétences Techniques' => Skills::where('user_id', $userId)->where('category', 'Competences_Techniques')->get(['name', 'level', 'category']),
                'Comportement' => Skills::where('user_id', $userId)->where('category', 'Comportement')->get(['name', 'level', 'category']),
                'Compétences Psycho-Socio' => Skills::where('user_id', $userId)->where('category', 'Competences_Psycho_Socio')->get(['name', 'level', 'category']),
                'Compétences Linguistiques' => Skills::where('user_id', $userId)->where('category', 'Competences_Linguistiques')->get(['name', 'level', 'category']),
            ];
                
            return response()->json([
                'user' => $user,
                'candidate' => $candidate,
                'experiences' => $experiences,
                'preferences' => $preferences,
                'skills' => $skills,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function show()
    {
        $userId = Auth::id();
    
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    
        $candidate = Candidat::where('user_id', $userId)->select('experience_time')->first();
    
        if (!$candidate) {
            return response()->json(['message' => 'No candidates found for the authenticated user.']);
        }
    
        return response()->json($candidate);
    }
    

    public function introduction(Request $request)
{
    // Validate input data
    $request->validate([
        'title' => 'required|string|max:255',
        'date_of_Birth' => 'required|date',
        'about' => 'required|string',
        'profile_photo' => 'required|file|mimes:jpg,png,jpeg|max:2048',
    ]);

        // Log the request header
        Log::info('Authorization Header: ' . $request->header('Authorization'));
        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

    // Create a new candidate record
    $candidate = new Candidat();
    $candidate->user_id = $user->id;
    $candidate->title = $request->title;
    $candidate->date_of_Birth = $request->date_of_Birth;
    $candidate->about = $request->about;
    $candidate->phone_number = $user->phone_number; // Assuming phone_number is already in the users table
    $candidate->status = 'Active';
    $candidate->registration_date = now();
    $candidate->location = $request->location; // NEW FIELD
    $candidate->CIN = $request->CIN; // NEW FIELD
    $candidate->last_login = null;

    // Handle profile photo upload
    if ($request->hasFile('profile_photo')) {
        $filePath = $request->file('profile_photo')->store('profile_photos', 'public');
        $candidate->profile_photo = $filePath;
    }

    $candidate->save();
    $user->accountType = "candidat";
    $user->introduction = 1;
    $user->save();
    // Return response with token and candidate data
    return response()->json(['message' => 'profile updated updated successfully.'], 200);

}


public function updateDescription(Request $request)
{
    // Validate the description field
    $request->validate([
        'description' => 'required|string|max:500',
    ]);

    // Log the Authorization Header for debugging (optional)
    Log::info('Authorization Header: ' . $request->header('Authorization'));

    // Get the authenticated user
    $user = auth()->user();

    if (!$user) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    // Find the candidate profile by user_id
    $candidate = Candidat::where('user_id', $user->id)->first();

    if (!$candidate) {
        return response()->json(['message' => 'Candidate profile not found.'], 404);
    }

    // Update the candidate's description
    $candidate->description = $request->description;
    $candidate->save();

    $user->descriptionorgeneral = 1;
    $user->save();

    return response()->json(['message' => 'Description updated successfully.'], 200);
}

public function updateExperience(Request $request)
{
    $validated = $request->validate([
        'experience' => 'required|integer|min:1|max:99',
    ]);

       // Log the Authorization Header for debugging (optional)
       Log::info('Authorization Header: ' . $request->header('Authorization'));

       // Get the authenticated user
       $user = auth()->user();
   
       if (!$user) {
           return response()->json(['message' => 'Unauthenticated.'], 401);
       }
   
       // Find the candidate profile by user_id
       $candidate = Candidat::where('user_id', $user->id)->first();
   
       if (!$candidate) {
           return response()->json(['message' => 'Candidate profile not found.'], 404);
       }
   

    $candidate->experience_time = $request->experience;
    $candidate->save();

    $user->experienceormission = 1;
    $user->save();

    return response()->json(['message' => 'Experience updated successfully.'], 200);
}


public function AddCandidateCv(Request $request)
{
    // Validate the CV file input
    $request->validate([
        'cv_file' => 'required|file|mimes:pdf|max:2048',
    ]);
    // Log the Authorization Header for debugging (optional)
    Log::info('Authorization Header: ' . $request->header('Authorization'));
    // Authenticate the user
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    // Fetch the candidate profile
    $candidate = Candidat::where('user_id', $user->id)->first();
    if (!$candidate) {
        return response()->json(['message' => 'Candidate not found.'], 404);
    }

    // Handle CV file upload
    if ($request->hasFile('cv_file')) {
        try {
            // Store the file
            $filePath = $request->file('cv_file')->store('cvs', 'public');

            // Update cv_path in the database
            $existingCvPaths = json_decode($candidate->cv_path, true) ?? [];
            $existingCvPaths[] = $filePath;

            $candidate->cv_path = json_encode($existingCvPaths);
            $candidate->save();

            $user->verification = 1;
            $user->save();

            return response()->json([
                'message' => 'CV uploaded successfully.',
                'cv_paths' => $existingCvPaths,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error uploading CV: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to upload CV. Please try again.'], 500);
        }
    }

    return response()->json(['message' => 'No CV file uploaded.'], 400);
}


public function getCandidateCv(Request $request)
{
    // Confirm the authenticated user
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    // Find the candidate
    $candidate = Candidat::where('user_id', $user->id)->first();

    if (!$candidate || !$candidate->cv_path) {
        return response()->json(['message' => 'CV not found.'], 404);
    }

    // Return the CV path in the response
    return response()->json(['cv_path' => $candidate->cv_path], 200);
}

}
