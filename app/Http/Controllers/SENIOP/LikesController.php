<?php
namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Likes;
use App\Models\Matchs;
use App\Models\ChatMessage;
use App\Models\ChatNotification;
use App\Models\ChatThread;
use App\Models\ChatUnreadCount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class LikesController extends Controller

{
    public function likeMission(Request $request)
    {
        // Ensure the user is authenticated
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    
        Log::info('Authorization Header: ' . $request->header('Authorization'));
        Log::info('User authenticated: ' . $user->id);
    
        $candidate_id = $request->input('candidate_id');
        $mission_id = $request->input('mission_id');
    
        Log::info("Incoming like from candidate_id {$candidate_id} to mission_id {$mission_id}");
    
        // Check if a like already exists (meaning recruiter already liked this candidate)
        $existing_like = Likes::where('candidate_id', $candidate_id)
            ->where('mission_id', $mission_id)
            ->first();

            // Check if a recruiter already liked this candidate for the mission
            $existing_like_type = Likes::where('candidate_id', $candidate_id)
                ->where('mission_id', $mission_id)
                ->where('type', 'recruiter')
                ->first();

            if ($existing_like_type) {
                Log::info("Recruiter already liked this candidate for Mission {$mission_id}");
                return response()->json([
                    'code' => 'like',
                    'message' => 'You already liked this candidate.',
                ], 200);
            }
            
        if (!$existing_like) {
            // No existing recruiter-like, save candidate's like
            Likes::create([
                'candidate_id' => $candidate_id,
                'mission_id' => $mission_id,
                'type' => 'recruiter', // or 'candidat' depending on who liked
            ]);
    
            Log::info("LIKE saved: Candidate {$candidate_id} liked Mission {$mission_id}");
    
            return response()->json([
                'code' => 'like',
                'message' => 'Liked successfully.',
            ], 200);
        }


        // LIKE already exists => it's a match!
        Log::info("MATCH condition detected for Candidate {$candidate_id} and Mission {$mission_id}");
    
    
        // Safety check: Make sure mission exists
        $mission = Mission::find($mission_id);
        if (!$mission) {
            Log::error("Mission not found: ID {$mission_id}");
            return response()->json(['error' => 'Mission not found'], 404);
        }
    
        // Create match
        $match = Matchs::create([
            'candidate_id' => $candidate_id,
            'mission_id' => $mission_id,
            'match_time' => now(),
        ]);
    
        Log::info("Match created: ID {$match->id}");
    
        // Get recruiter ID from mission
        $recruiter_id = $mission->user_id;
    
        // Create chat thread
        $thread = ChatThread::create([
            'candidate_id' => $candidate_id,
            'mission_id' => $mission_id,
            'last_message_at' => now(),
        ]);
    
        Log::info("ChatThread created: ID {$thread->id}");
    
        // Insert "matched!" messages
        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $recruiter_id,
            'sender_type' => 'recruiter',
            'message' => 'matched!',
            'is_seen' => false,
        ]);
    
        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $candidate_id,
            'sender_type' => 'candidat',
            'message' => 'matched!',
            'is_seen' => false,
        ]);
    
        // Remove the like after creating the match
        $existing_like->delete();
        Log::info("Deleted old like after match");
    
        return response()->json([
            'code' => 'match',
            'message' => "🎉 It's a match!",
            'thread_id' => $thread->id,
        ], 200);
    }
    
    
    
    public function likeMissioncandidate(Request $request)
{
    Log::info('Authorization Header: ' . $request->header('Authorization'));

    // Confirm the authenticated user
    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // Fetch the candidate associated with the authenticated user
    $candidate = Candidat::where('user_id', $user->id)->first();

    Log::info('Fetched Candidate: ', ['candidate' => $candidate]);

    if (!$candidate) {
        return response()->json(['error' => 'Candidate not found'], 404);
    }

    $candidate_id = $candidate->user_id;
    $mission_id = $request->input('mission_id');

    // Save the candidate's like for the mission
    $existing_like = Likes::where('candidate_id', $candidate_id)
        ->where('mission_id', $mission_id)
        ->first();

    // Check if a recruiter has already liked this candidate for the mission
    $existing_like_type = Likes::where('candidate_id', $mission_id)
        ->where('mission_id', $candidate_id)
        ->where('type', 'candidat')
        ->first();

    if ($existing_like_type) {
        Log::info("Recruiter already liked this candidate for Mission {$mission_id}");
        return response()->json([
            'code' => 'like',
            'message' => 'You already liked this Mission.',
        ], 200);
    }

    if (!$existing_like) {
        // If no like exists, create a like for the candidate
        Likes::create([
            'candidate_id' => $candidate_id,
            'mission_id' => $mission_id,
            'type' => 'candidat', // Candidate liked the mission
        ]);

        Log::info("LIKE saved: Candidate {$candidate_id} liked Mission {$mission_id}");

        return response()->json([
            'code' => 'like',
            'message' => 'Liked successfully.',
        ], 200);
    }

    // If a recruiter has already liked the candidate, create a match
    Log::info("MATCH condition detected for Candidate {$candidate_id} and Mission {$mission_id}");

    // Create the match
    $match = Matchs::create([
        'candidate_id' => $candidate_id,
        'mission_id' => $mission_id,
        'match_time' => now(),
    ]);

    Log::info("Match created: ID {$match->id}");

    // Create the chat thread
    $thread = ChatThread::create([
        'candidate_id' => $candidate_id,
        'mission_id' => $mission_id,
        'last_message_at' => now(),
    ]);

    Log::info("ChatThread created: ID {$thread->id}");

    // Insert matched messages
    $recruiter_id = Mission::find($mission_id)->user_id;

    ChatMessage::create([
        'thread_id' => $thread->id,
        'sender_id' => $recruiter_id,
        'sender_type' => 'recruiter',
        'message' => 'matched!',
        'is_seen' => false,
    ]);

    ChatMessage::create([
        'thread_id' => $thread->id,
        'sender_id' => $candidate_id,
        'sender_type' => 'candidat',
        'message' => 'matched!',
        'is_seen' => false,
    ]);

    // Remove the like after the match is created
    $existing_like->delete();
    Log::info("Deleted old like after match");

    return response()->json([
        'code' => 'match',
        'message' => "🎉 It's a match!",
        'thread_id' => $thread->id,
    ], 200);
}

    
}