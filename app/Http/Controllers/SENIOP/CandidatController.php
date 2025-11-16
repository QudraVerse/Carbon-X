<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\likes;
use App\Models\Matchs;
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

    public function Cupdateswipnumber(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) return response()->json(['error' => 'Unauthorized'], 401);

            $user = User::find($userId);
            if (!$user) return response()->json(['error' => 'User not found'], 404);

            $candidate = Candidat::where('user_id', $userId)->first();
            if (!$candidate) return response()->json(['error' => 'Candidate not found'], 404);

            $plans = [
                'acces_limite' => 'swipes_acces_limite',
                'premium' => 'swipes_acces_premium',
            ];

            if (!isset($plans[$candidate->plan])) {
                return response()->json(['error' => 'Invalid plan type'], 400);
            }

            $fieldToUpdate = $plans[$candidate->plan];
            $candidate->$fieldToUpdate = $request->input('remaining_swipes');
            $candidate->save();

            return response()->json(['message' => 'Swipe count updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error', 'details' => $e->getMessage()], 500);
        }
    }

    public function getCandidatPLAN(Request $request)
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

            // Fetch candidate details
            $candidate = Candidat::where('user_id', $userId)->first();
            if (!$candidate) {
                return response()->json(['error' => 'candidate not found'], 404);
            }

            // Define the plan attributes dynamically
            $plans = [
                'acces_limite' => ['messages_directs' => 'messages_directs_acces_limite', 'swipes' => 'swipes_acces_limite'],
                'premium'      => ['messages_directs' => 'messages_directs_premium', 'swipes' => 'swipes_acces_premium'],
            ];

            // Check if the plan exists
            if (!isset($plans[$candidate->plan])) {
                return response()->json(['error' => 'Invalid plan type'], 400);
            }

            // Dynamically build response
            $planData = $plans[$candidate->plan];

            $response = [
                'plan' => $candidate->plan,
                'messages_directs' => (int)$candidate->{$planData['messages_directs']},
                'swipes' => (int)$candidate->{$planData['swipes']},
            ];

            return response()->json($response, 200);

        } catch (\Exception $e) {
            // Log the exception
            Log::error("Error in getcandidatePLAN: " . $e->getMessage());

            return response()->json(['error' => 'Server Error', 'message' => $e->getMessage()], 500);
        }
    }

    public function Candidatesforu(int $missionId)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                Log::error('Unauthorized access attempt. User ID is missing.');
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Get mission details
            $mission = Mission::find($missionId);
            if (!$mission) {
                return response()->json(['error' => 'Mission not found'], 404);
            }

            $experienceLevel = $mission->experienceLevel ?? "0 à 2 ans";

            $missions = Mission::whereHas('recruiter', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->pluck('title')->toArray();

            $candidates = Candidat::with('user')
                ->whereNotIn('user_id', function ($query) use ($missionId) {
                    $query->select('candidate_id')
                          ->from('likes')
                          ->where('mission_id', $missionId);
                })
                ->whereNotIn('user_id', function ($query) use ($missionId) {
                    $query->select('candidate_id')
                          ->from('matches')
                          ->where('mission_id', $missionId);
                })
                ->get();

            // Filter candidates where matchRate > 90
            $candidatesData = $candidates->map(function ($candidate) use ($missions, $experienceLevel, $missionId) {
                $user = $candidate->user;

                // Fetch all skills for this candidate
                $skills = Skills::where('user_id', $candidate->user_id)->get();

                // Categorize skills
                $psychologiqueSkills = $skills->where('category', 'Competences_Psycho_Socio');
                $fonctionnelsSkills = $skills->where('category', 'Competences_Techniques');
                $comportementsSkills = $skills->where('category', 'Comportement');
                $languesSkills = $skills->where('category', 'Langues');

                // Fetch skills required for the mission
                $missionSkills = Skills::where('mission_id', $missionId)->get();
                $psychologiqueSkillsMission = $missionSkills->where('category', 'Competences_Psycho_Socio');
                $fonctionnelsSkillsMission = $missionSkills->where('category', 'Competences_Techniques');
                $comportementsSkillsMission = $missionSkills->where('category', 'Comportement');
                $languesSkillsMission = $missionSkills->where('category', 'Langues');

                // Calculate Points
                $candidatePoints = [
                    $this->calculateExperienceScore($candidate->experience_time ?? 0),
                    $this->calculateSkillsScore($psychologiqueSkills),
                    $this->calculateSkillsScore($fonctionnelsSkills),
                    $this->calculateSkillsScore($comportementsSkills),
                    $this->calculateSkillsScore($languesSkills),
                ];

                $jobPoints = [
                    $this->calculateExperienceScoreMission($experienceLevel),
                    $this->calculateSkillsScore($psychologiqueSkillsMission),
                    $this->calculateSkillsScore($fonctionnelsSkillsMission),
                    $this->calculateSkillsScore($comportementsSkillsMission),
                    $this->calculateSkillsScore($languesSkillsMission),
                ];

                // Calculate match rate dynamically
                $matchRate = $this->calculateMatchRate($candidatePoints, $jobPoints);
                $skillsResult = $this->normalSkillshighlightedSkills($missionSkills, $skills);

                $candidateImage = $candidate->profile_photo
                    ? env('APP_URL') . 'storage/app/public/' . $candidate->profile_photo
                    : env('APP_URL') . 'storage/app/public/default.png';

                // Only return candidates with matchRate greater than 90
                if ($matchRate > 90) {
                    return [
                        'id' => $user->id,
                        'image' => $candidateImage,
                        'name' => $user->name,
                        'title' => $candidate->title ?? 'Unknown Role',
                        'experience' => $candidate->experience_time ?? 0,
                        'location' => $candidate->location ?? 'Unknown Location',
                        'description' => $candidate->description ?? 'No description provided.',
                        'highlightedSkills' => $skillsResult['highlightedSkills'] ?: [''],
                        'normalSkills' => $normalSkills = $skillsResult['normalSkills'] ?: [''],
                        'matchRate' => $matchRate ?? 10,
                    ];
                }

                return null; // Skip candidates with matchRate <= 90
            })->filter()->values(); // Remove null values from the list

            return response()->json(['candidatesData' => $candidatesData], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            Log::error('Error fetching candidates: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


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
                $companyImage = $mission->recruiter->company->logo
                    ? env('APP_URL').'storage/app/public/'. $mission->recruiter->company->logo
                    : env('APP_URL').'storage/storage/app/public/default.png';

                // Ensure no division by zero
                $totalSkills = max(count($missionSkills), 1);
                $matchPercentage = (count($matchingSkills) / $totalSkills) * 100;
                $formattedMatchPercentage = number_format($matchPercentage, 2, '.', '');


                if ($matchPercentage >= 90 || $preferenceMatch) {
                    $matchingMissions[] = [
                        "image" => $companyImage,
                        "title" => (string) ($mission->title ?? "NO TITLE"),
                        "name" => (string) (optional($mission->recruiter->company)->company_name ?? "NO COMPANY"),
                        "location" => (string) ($mission->location ?? "NO location"),
                        "date_debut" => (string) ($mission->date_debut ?? "N/A"),
                        "description" => (string) ($mission->description ?? "No description available"),
                        "skills" => array_values($matchingSkills ?? []), // ensure array index is clean
                        "premium" => !empty($user->premium) && $user->premium == 1,
                        "matchRate" => $formattedMatchPercentage ?? 15,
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
                            'id' => $experience->id,
                            'title' => $experience->title,
                            'company' => $experience->entreprise,
                            'from' => $experience->date_debut,
                            'to' => $experience->date_fin,
                            'description' => $experience->description,
                            'premium' => $user->premium == 1 ? true : false,

                        ];
                    });

                    $candidateImage = $candidate->profile_photo
                    ? env('APP_URL') . 'storage/app/public/' . $candidate->profile_photo
                    : env('APP_URL') . 'storage/app/public/default.png';

                    // Build response
                    return response()->json([
                        'id' => $user->id,
                        'name' => $user->name,
                        'age' => $candidate->experience_time,
                        'experienceTitle' => $candidate->title,
                        'currentPlan' => $user->premium == 0 ? 'Plan Gratuit' : 'Premium+',
                        'upgradePlan' => $user->premium == 1 ? 'Premium+' : 'Upgrade to Premium+',
                        'description' => $candidate->description,
                        'missions' => $missions,
                        'skills' => $skills, // This will now return ["HTML", "Java", "Kotlin", ...]
                        'image' => $candidateImage,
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
                    $userId = Auth::id();
                    if (!$userId) {
                        Log::error('Unauthorized access attempt. User ID is missing.');
                        return response()->json(['error' => 'Unauthorized'], 401);
                    }

                    // Get mission details
                    $mission = Mission::find($missionId);
                    if (!$mission) {
                        return response()->json(['error' => 'Mission not found'], 404);
                    }

                    $experienceLevel = $mission->experienceLevel ?? "0 à 2 ans";

                    $missions = Mission::whereHas('recruiter', function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    })->pluck('title')->toArray();

                    $candidates = Candidat::with('user')
                    ->whereNotIn('user_id', function ($query) use ($missionId) {
                        $query->select('candidate_id')
                              ->from('likes')
                              ->where('mission_id', $missionId)
                              ->where('type', 'recruiter');
                    })
                    ->whereNotIn('user_id', function ($query) use ($missionId) {
                        $query->select('candidate_id')
                              ->from('matches')
                              ->where('mission_id', $missionId);
                    })
                    ->get();


                    $candidatesData = $candidates->map(function ($candidate) use ($missions, $experienceLevel, $missionId) {
                        $user = $candidate->user;

                        // Fetch all skills for this candidate
                        $skills = Skills::where('user_id', $candidate->user_id)->get();


                        // Categorize skills
                        $psychologiqueSkills = $skills->where('category', 'Competences_Psycho_Socio');
                        $fonctionnelsSkills = $skills->where('category', 'Competences_Techniques');
                        $comportementsSkills = $skills->where('category', 'Comportement');
                        $languesSkills = $skills->where('category', 'Langues');

                        // Fetch skills required for the mission
                        $missionSkills = Skills::where('mission_id', $missionId)->get();
                        $psychologiqueSkillsMission = $missionSkills->where('category', 'Competences_Psycho_Socio');
                        $fonctionnelsSkillsMission = $missionSkills->where('category', 'Competences_Techniques');
                        $comportementsSkillsMission = $missionSkills->where('category', 'Comportement');
                        $languesSkillsMission = $missionSkills->where('category', 'Langues');

                        // Calculate Points
                        $candidatePoints = [
                            $this->calculateExperienceScore($candidate->experience_time ?? 0),
                            $this->calculateSkillsScore($psychologiqueSkills),
                            $this->calculateSkillsScore($fonctionnelsSkills),
                            $this->calculateSkillsScore($comportementsSkills),
                            $this->calculateSkillsScore($languesSkills),
                        ];

                        $jobPoints = [
                            $this->calculateExperienceScoreMission($experienceLevel),
                            $this->calculateSkillsScore($psychologiqueSkillsMission),
                            $this->calculateSkillsScore($fonctionnelsSkillsMission),
                            $this->calculateSkillsScore($comportementsSkillsMission),
                            $this->calculateSkillsScore($languesSkillsMission),
                        ];

                        // Calculate match rate dynamically
                        $matchRate = $this->calculateMatchRate($candidatePoints, $jobPoints);
                        $skillsResult = $this->normalSkillshighlightedSkills($missionSkills, $skills);

                        $candidateImage = $candidate->profile_photo
                            ? env('APP_URL') . 'storage/app/public/' . $candidate->profile_photo
                            : env('APP_URL') . 'storage/app/public/default.png';

                        return [
                            'id' => $user->id,
                            'name' => $user->name,
                            'role' => $candidate->title ?? 'Unknown Role',
                            'experience' => $candidate->experience_time ?? 0,
                            'location' => $candidate->location ?? 'Unknown Location',
                            'mission' => $candidate->title ?? 'No Mission Specified',
                            'allMissions' => $missions,
                            'titles' => ['Expérience', 'Psychologique', 'Fonctionnels', 'Comportements', 'Langues'],
                            'candidatePoints' => $candidatePoints,
                            'jobPoints' => $jobPoints,
                            'description' => $candidate->description ?? 'No description provided.',
                            'highlightedSkills' => $skillsResult['highlightedSkills'] ?: [''],
                            'normalSkills' => $normalSkills = $skillsResult['normalSkills'] ?: [''],
                            'matchRate' => $matchRate ?? 10,
                            'image' => $candidateImage,
                        ];
                    });

                    return response()->json(['candidatesData' => $candidatesData], 200, [], JSON_PRETTY_PRINT);
                } catch (\Exception $e) {
                    Log::error('Error fetching candidates: ' . $e->getMessage());
                    return response()->json(['error' => $e->getMessage()], 500);
                }
            }

            private function calculateMatchRate(array $candidatePoints, array $jobPoints)
            {
                if (empty($candidatePoints) || empty($jobPoints)) {
                    return 0; // No data available, return 0% match
                }

                $totalWeight = count($jobPoints);
                $scoreSum = 0;

                foreach ($candidatePoints as $index => $candidateScore) {
                    $jobScore = $jobPoints[$index] ?? 0;


                    if ($jobScore > 0) {
                        $scoreSum += min($candidateScore / $jobScore, 1); // Normalize and cap at 1
                    }
                }

                return round(($scoreSum / $totalWeight) * 100, 2); // Convert to percentage
            }

            private function normalSkillshighlightedSkills($missionSkills, $candidateSkills)
            {
                $missionSkillNames = $missionSkills->pluck('name')->toArray();
                $candidateSkillNames = $candidateSkills->pluck('name')->toArray();

                // Identify highlighted skills (skills that exist in both mission and candidate)
                $highlightedSkills = array_intersect($missionSkillNames, $candidateSkillNames);

                // Identify normal skills (skills that exist only in candidate but not in mission)
                $normalSkills = array_diff($candidateSkillNames, $highlightedSkills);

                return [
                    'highlightedSkills' => array_values($highlightedSkills), // Ensure indexed array
                    'normalSkills' => array_values($normalSkills),
                ];
            }

            /**
             * Calculate experience score for a candidate based on years of experience.
             */
            private function calculateExperienceScore($experience)
            {
                return match (true) {
                    $experience >= 26 => 5.0,
                    $experience >= 16 => 4.5,
                    $experience >= 8 => 4.0,
                    $experience >= 3 => 3.0,
                    default => 1.5
                };
            }

            /**
             * Calculate experience score for a mission.
             */
            private function calculateExperienceScoreMission($experienceLevel)
            {
                return match ($experienceLevel) {
                    "+26 ans" => 5.0,
                    "16 à 25 ans" => 4.5,
                    "8 à 15 ans" => 4.0,
                    "3 à 7 ans" => 3.0,
                    "0 à 2 ans" => 1.5,
                    default => 1.5
                };
            }

            /**
             * Calculate skills score based on levels.
             */
            private function calculateSkillsScore($skills)
            {
                if ($skills->isEmpty()) {
                    return 2.5; // Default if no skills
                }

                $totalScore = $skills->reduce(function ($sum, $skill) {
                    return $sum + match ($skill->level) {
                        2 => 5.0,
                        1 => 3.8,
                        default => 2.5
                    };
                }, 0);

                return $totalScore / max(1, $skills->count()); // Average score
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



public function deleteExperience($id)
{
    try {
        // 🔍 Find the experience by its ID
        $experience = \App\Models\Experiencecandidates::find($id);

        // ❌ If not found, return 404 response
        if (!$experience) {
            return response()->json([
                'success' => false,
                'message' => 'Experience not found',
            ], 404);
        }

        // 🗑️ Delete the experience
        $experience->delete();

        // ✅ Return success response
        return response()->json([
            'success' => true,
            'message' => 'Experience deleted successfully',
        ], 200);

    } catch (\Exception $e) {
        // ⚠️ Handle any unexpected errors
        return response()->json([
            'success' => false,
            'message' => 'Error deleting experience',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function updateProfilePhoto(Request $request)
{
    // Validate the uploaded file
    $request->validate([
        'profile_photo' => 'required|file|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Get the authenticated user
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    // Fetch the candidate profile linked to this user
    $candidate = Candidat::where('user_id', $user->id)->first();
    if (!$candidate) {
        return response()->json(['message' => 'Candidate profile not found.'], 404);
    }

    // Check if the request contains a file
    if ($request->hasFile('profile_photo')) {
        try {
            // Store the new profile photo inside storage/app/public/profile_photos
            $filePath = $request->file('profile_photo')->store('profile_photos', 'public');

            // Optionally delete the old profile photo if it exists
            if ($candidate->profile_photo && \Storage::disk('public')->exists($candidate->profile_photo)) {
                \Storage::disk('public')->delete($candidate->profile_photo);
            }

            // Update the candidate model with the new file path
            $candidate->profile_photo = $filePath;
            $candidate->save();

            // Define the public URL (we’ll handle the route below)
            $url = env('APP_URL') . 'storage/app/public/' . $filePath;

            return response()->json([
                'message' => 'Profile photo updated successfully.',
                'profile_photo_url' => $url,
            ], 200);

        } catch (\Exception $e) {
            // Log the error and return a 500 response
            \Log::error('Error updating profile photo: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update profile photo.'], 500);
        }
    }

    // No file was uploaded in the request
    return response()->json(['message' => 'No file uploaded.'], 400);
}


public function updateCandidateInfo(Request $request, $userId)
{
    try {
        $user = User::findOrFail($userId);
        $candidate = Candidat::where('user_id', $userId)->firstOrFail();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'experience_time' => 'sometimes|integer|min:0',
            'title' => 'sometimes|string|max:255',
        ]);

        if (isset($validated['name'])) {
            $user->name = $validated['name'];
            $user->save();
        }

        if (isset($validated['experience_time'])) {
            $candidate->experience_time = $validated['experience_time'];
        }

        if (isset($validated['title'])) {
            $candidate->title = $validated['title'];
        }

        $candidate->save();

        return response()->json([
            'message' => 'Candidate updated successfully',
            'candidate' => [
                'name' => $user->name,
                'age' => $candidate->experience_time,
                'experienceTitle' => $candidate->title,
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}



    public function updateToPremium(Request $request, $userId)
    {
        try {
            // must be logged in
            if (!Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // find candidate by USER ID
            $candidate = Candidat::where('user_id', $userId)->first();

            if (!$candidate) {
                return response()->json(['error' => 'Candidate not found'], 404);
            }

            // Update the plan to "premium" and set payment date
            $candidate->plan = 'premium';
            $candidate->date_payement = now();
            $candidate->save();

            // Also update the user's premium status if needed
            $user = User::find($candidate->user_id);
            if ($user) {
                $user->premium = 1;
                $user->save();
            }

            // Return success response with updated candidate info
            return response()->json([
                'success' => true,
                'message' => 'Candidate plan updated to premium successfully',
                'candidate' => [
                    'id' => $candidate->id,
                    'user_id' => $candidate->user_id,
                    'plan' => $candidate->plan,
                    'date_payement' => $candidate->date_payement,
                    'title' => $candidate->title,
                    'location' => $candidate->location,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error updating candidate to premium: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to update candidate plan',
                'message' => $e->getMessage()
            ], 500);
        }
    }





}
