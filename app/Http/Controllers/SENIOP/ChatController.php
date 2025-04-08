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





    // 🔹 Get all candidates chatting under a mission

    public function getCandidatesByMission(int $missionId)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                Log::error('Unauthorized access attempt. User ID is missing.');
                return response()->json(['error' => 'Unauthorized'], 401);
            }
    
            $mission = Mission::where('id', $missionId)
                ->whereHas('recruiter', function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                })->first();
    
            if (!$mission) {
                return response()->json(['error' => 'Mission not found or unauthorized'], 404);
            }
    
            // Get all threads under this mission
            $threads = ChatThread::where('mission_id', $missionId)->get();
    
            // Extract all candidate IDs from threads
            $candidateIds = $threads->pluck('candidate_id')->unique()->toArray();
    
            // Fetch candidates with user data
            $candidates = Candidat::with('user')
                ->whereIn('user_id', $candidateIds)
                ->get()
                ->keyBy('user_id'); // Keyed for fast lookup
    
            // Prepare final result by merging thread and candidate data
            $candidatesData = $threads->map(function ($thread) use ($candidates) {
                $candidate = $candidates->get($thread->candidate_id);
    
                if (!$candidate || !$candidate->user) {
                    return null;
                }
    
                $user = $candidate->user;
    
                $candidateImage = $candidate->profile_photo
                    ? env('APP_URL') . '/storage/app/public/' . $candidate->profile_photo
                    : env('APP_URL') . '/storage/app/public/default.png';
    
                return [
                    'thread_id' => $thread->id,
                    'id' => $candidate->id,
                    'image' => $candidateImage,
                    'name' => $user->name,
                    'title' => $candidate->title ?? 'Unknown Role',
                    'experience' => (int) $candidate->experience_time ?? 0,
                    'last_message_at' => $thread->last_message_at,
                ];
            })->filter()->values();
    
            return response()->json(['candidatesData' => $candidatesData], 200, [], JSON_PRETTY_PRINT);
    
        } catch (\Exception $e) {
            Log::error('Error fetching candidates: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    

     // 🔹 Get all missions this candidate is chatting with
     public function getMissionsByCandidate()
     {
         try {
             $userId = Auth::id();
             if (!$userId) {
                 return response()->json(['error' => 'Unauthorized'], 401);
             }
     
             // Get the candidate associated with this user
             $candidate = Candidat::where('user_id', $userId)->first();
             if (!$candidate) {
                 return response()->json(['error' => 'Candidate not found'], 404);
             }
             Log::info('Candidate ID: ' . $candidate->user_id); // 👈 This logs the candidate ID
             // Get all chat threads for this candidate, with related mission and recruiter info
             $threads = ChatThread::where('candidate_id', $candidate->user_id)
                 ->with('mission.recruiter.company', 'mission.recruiter.user')
                 ->get();
     
             // Format and return the data
             $missionsData = $threads->map(function ($thread) {
                 $mission = $thread->mission;
                 if (!$mission) return null;
     
                 $recruiter = $mission->recruiter;
                 $company = $recruiter?->company;
                 $missionImage = $mission->image ?? asset('images/default_mission_image.jpg');
     
                 return [
                     'thread_id' => $thread->id,
                     'mission_id' => $mission->id,
                     'image' => $missionImage,
                     'mission_title' => $mission->title,
                     'location' => $recruiter?->location ?? 'Unknown Location',
                     'company' => $company?->company_name ?? 'Unknown Company',
                     'last_message_at' => $thread->last_message_at,
                 ];
             })->filter(); // Filter out any nulls (in case mission was soft-deleted or missing)
     
             return response()->json(['missions' => $missionsData->values()], 200);
         } catch (\Exception $e) {
             Log::error('Error in getMissionsByCandidate: ' . $e->getMessage());
             return response()->json(['error' => 'Internal Server Error'], 500);
         }
     }
     
     
}