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
use App\Models\ChatMessage;
use App\Models\ChatNotification;
use App\Models\ChatThread;
use App\Models\ChatUnreadCount;
use App\Models\Recruiter;
use App\Models\Companies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class ChatController extends Controller
{


    public function getMessagesByThread(int $threadId)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
    
            // You can add extra validation if necessary (check if user is part of the thread)
            $messages = ChatMessage::where('thread_id', $threadId)
                ->orderBy('created_at', 'asc')
                ->get();
    
            return response()->json(['messages' => $messages], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

public function sendMessage(Request $request)
{
    $validated = $request->validate([
        'thread_id' => 'required|integer',
        'message' => 'required|string',
    ]);

    try {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        // Determine sender type based on the user's account type.
        // Assumes a field `account_type` exists in your User model.
        $senderType = ($user->accountType === 'candidat') ? 'candidat' : 'recruiter';
        
        // Create the new chat message.
        $chatMessage = ChatMessage::create([
            'thread_id'   => $validated['thread_id'],
            'sender_id'   => $user->id,
            'sender_type' => $senderType,
            'message'     => $validated['message'],
            'is_seen'     => 0,
        ]);
        
        // Update unread counts logic.
        // For example, find or create a record for the other participant and increment its unread count.
        $otherUserId = $this->getOtherUserId($validated['thread_id'], $user->id);
        if ($otherUserId) {
            $unreadCountRecord = ChatUnreadCount::firstOrCreate(
                ['thread_id' => $validated['thread_id'], 'user_id' => $otherUserId],
                ['unread_count' => 0]
            );
            $unreadCountRecord->increment('unread_count');
        }

        return response()->json(['message' => 'Message sent', 'data' => $chatMessage], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

/**
 * Helper function to determine the other participant's user id in a thread.
 * Adjust the logic below based on how your ChatThread model stores participants.
 */
protected function getOtherUserId($threadId, $currentUserId)
{
    $thread = ChatThread::find($threadId);
    if (!$thread) {
        return null;
    }
    
    // For example, assume your ChatThread has candidate_id and recruiter_id columns.
    // If the current user is the recruiter, then the other user is the candidate, and vice versa.
    if ($currentUserId == $thread->recruiter_id) {
        return $thread->candidate_id;
    } else {
        return $thread->recruiter_id;
    }
}




protected function normalSkillshighlightedSkills($missionSkills, $candidateSkills)
{
    // Get the skill names
    $missionSkillNames = $missionSkills->pluck('name')->toArray();
    $candidateSkillNames = $candidateSkills->pluck('name')->toArray();

    // Skills in both mission and candidate
    $highlightedSkills = array_intersect($missionSkillNames, $candidateSkillNames);

    // Skills candidate has but mission doesn't
    $normalSkills = array_diff($candidateSkillNames, $highlightedSkills);

    return [
        'highlightedSkills' => array_values($highlightedSkills),
        'normalSkills' => array_values($normalSkills),
    ];
}

protected function calculateExperienceScore($experienceTime)
{
    // Example: 1 point per year, max 10 points
    return min(intval($experienceTime), 10);
}

/**
 * Calculate experience score for a mission (requiredExperience string like '0 à 2 ans')
 */
protected function calculateExperienceScoreMission($requiredExperience)
{
    // Example logic: convert string to score
    if (str_contains($requiredExperience, '0 à 2')) return 2;
    if (str_contains($requiredExperience, '2 à 5')) return 5;
    if (str_contains($requiredExperience, '5 à 10')) return 8;
    return 10; // default max score
}

/**
 * Calculate skills score
 */
protected function calculateSkillsScore($skills)
{
    // Example: 1 point per skill, max 10
    return min(count($skills), 10);
}

/**
 * Calculate match rate between candidate and job points
 */
protected function calculateMatchRate($candidatePoints, $jobPoints)
{
    if (count($candidatePoints) !== count($jobPoints) || empty($jobPoints)) return 0;
    
    $totalCandidate = array_sum($candidatePoints);
    $totalJob = array_sum($jobPoints);
    
    return $totalJob > 0 ? round(($totalCandidate / $totalJob) * 100) : 0;
}


    // 🔹 Get all candidates chatting under a mission
public function getCandidatesByMission(int $missionId)
{
    try {
        $userId = Auth::id();
        if (!$userId) {
            Log::error('Unauthorized access attempt. User ID is missing.');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Ensure the recruiter owns this mission
        $mission = Mission::where('id', $missionId)
            ->whereHas('recruiter', fn($q) => $q->where('user_id', $userId))
            ->first();

        if (!$mission) {
            return response()->json(['error' => 'Mission not found or unauthorized'], 404);
        }

        $threads = ChatThread::where('mission_id', $missionId)->get();
        $candidateIds = $threads->pluck('candidate_id')->unique()->toArray();

        $candidates = Candidat::with('user')->whereIn('user_id', $candidateIds)->get()->keyBy('user_id');

        $candidatesData = $threads->map(function ($thread) use ($candidates, $mission, $missionId) {
            $candidate = $candidates->get($thread->candidate_id);
            if (!$candidate || !$candidate->user) return null;

            $user = $candidate->user;

            // Candidate image
            $candidateImage = $candidate->profile_photo
                ? env('APP_URL') . '/storage/app/public/' . $candidate->profile_photo
                : env('APP_URL') . '/storage/app/public/default.png';

            // Candidate skills
            $skills = Skills::where('user_id', $candidate->user_id)->get();
            $missionSkills = Skills::where('mission_id', $missionId)->get();

            $skillsResult = $this->normalSkillshighlightedSkills($missionSkills, $skills);

            // Match rate
            $candidatePoints = [
                $this->calculateExperienceScore($candidate->experience_time ?? 0),
                $this->calculateSkillsScore($skills->where('category', 'Competences_Psycho_Socio')),
                $this->calculateSkillsScore($skills->where('category', 'Competences_Techniques')),
                $this->calculateSkillsScore($skills->where('category', 'Comportement')),
                $this->calculateSkillsScore($skills->where('category', 'Langues')),
            ];

            $jobPoints = [
                $this->calculateExperienceScoreMission($mission->experienceLevel ?? '0 à 2 ans'),
                $this->calculateSkillsScore($missionSkills->where('category', 'Competences_Psycho_Socio')),
                $this->calculateSkillsScore($missionSkills->where('category', 'Competences_Techniques')),
                $this->calculateSkillsScore($missionSkills->where('category', 'Comportement')),
                $this->calculateSkillsScore($missionSkills->where('category', 'Langues')),
            ];

            $matchRate = $this->calculateMatchRate($candidatePoints, $jobPoints);

            // Candidate CVs
            $cvPaths = $candidate->cv_path ? json_decode($candidate->cv_path, true) : [];

            return [
                'thread_id' => $thread->id,
                'id' => $candidate->id,
                'name' => $user->name,
                'role' => $candidate->title ?? 'Unknown Role',
                'experience' => $candidate->experience_time ?? 0,
                'location' => $candidate->location ?? 'Unknown Location',
                'description' => $candidate->description ?? 'No description provided.',
                'highlightedSkills' => $skillsResult['highlightedSkills'] ?: [],
                'normalSkills' => $skillsResult['normalSkills'] ?: [],
                'matchRate' => $matchRate,
                'image' => $candidateImage,
                'cv' => $cvPaths,
                'last_message_at' => $thread->last_message_at,
            ];
        })->filter()->values();

        return response()->json(['candidatesData' => $candidatesData], 200, [], JSON_PRETTY_PRINT);

    } catch (\Exception $e) {
        Log::error('Error fetching candidates: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    
    
////////
     // 🔹 Get all missions this candidate is chatting with
public function getMissionsByCandidate()
{
    try {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Get candidate
        $candidate = Candidat::where('user_id', $userId)->first();
        if (!$candidate) {
            return response()->json(['error' => 'Candidate not found'], 404);
        }

        Log::info('Candidate ID: ' . $candidate->user_id);

        // Get all chat threads for this candidate, with related mission and recruiter info
        $threads = ChatThread::where('candidate_id', $candidate->user_id)
            ->with('mission.recruiter.company', 'mission.preferences')
            ->get();

        // Format and return the data
        $missionsData = $threads->map(function ($thread) use ($userId) {
            $mission = $thread->mission;
            if (!$mission) return null;

            $recruiter = $mission->recruiter;
            $company = $recruiter?->company;

            // ✅ Handle preferences (for tags)
            $tags = [];
            $preferences = $mission->preferences ? $mission->preferences->toArray() : [];
            if ($preferences['temps_plein'] ?? 0) $tags[] = 'Temps Plein';
            if ($preferences['temps_partiel'] ?? 0) $tags[] = 'Temps Partiel';
            if ($preferences['freelance'] ?? 0) $tags[] = 'Freelance';
            if ($preferences['presencial'] ?? 0) $tags[] = 'Présentiel';
            if ($preferences['hybride'] ?? 0) $tags[] = 'Hybride';
            if ($preferences['a_distance'] ?? 0) $tags[] = 'À Distance';
            if (empty($tags)) $tags = ['Temps Plein', 'Présentiel'];

            // ✅ Handle mission skills (from JSON field)
            $skills = json_decode($mission->benefits, true) ?? [];

            // ✅ Company image
            $companyImage = $company?->logo
                ? env('APP_URL') . '/storage/app/public/' . $company->logo
                : env('APP_URL') . '/storage/app/public/default.png';

            // ✅ Mission image (optional field)
            $missionImage = $mission->image
                ? env('APP_URL') . '/storage/app/public/' . $mission->image
                : asset('images/default_mission_image.jpg');

            // ✅ Job details
            return [
                'thread_id'       => $thread->id,
                'mission_id'      => $mission->id,
                'mission_title'   => $mission->title,
                'mission_summary' => $mission->description ?? 'No description provided.',
                'company'         => $company?->company_name ?? 'Unknown Company',
                'location'        => $recruiter?->location ?? 'Unknown Location',
                'tags'            => $tags,
                'skills'          => $skills,
                'image'           => $missionImage,
                'company_image'   => $companyImage,
                'last_message_at' => $thread->last_message_at,
            ];
        })->filter();

        return response()->json(['missions' => $missionsData->values()], 200);

    } catch (\Exception $e) {
        Log::error('Error in getMissionsByCandidate: ' . $e->getMessage());
        return response()->json(['error' => 'Internal Server Error'], 500);
    }
}

     
     
}