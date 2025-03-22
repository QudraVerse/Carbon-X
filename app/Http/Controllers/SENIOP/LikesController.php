<?php
namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\likes;
use App\Models\Matchs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class LikesController extends Controller

{
    // Store a like and check if it's a match
    public function likeMission(Request $request)
    {
        // Log the Authorization header to verify if it's being received correctly
        Log::info('Authorization Header: ' . $request->header('Authorization'));
        // Confirm the authenticated user
 
    
        // Validate the incoming request
        $request->validate([
            'candidate_id' => 'required|exists:users,id',
            'mission_id' => 'required|exists:mission,id',
        ]);

        // Store the like in the likes table
        $like = Likes::create([
            'candidate_id' => $request->candidate_id,
            'mission_id' => $request->mission_id,
        ]);

        Log::info("Candidate {$request->candidate_id} liked Mission {$request->mission_id}");

        // Check if the recruiter of the mission has already liked the candidate
        $recruiter_id = Mission::find($request->mission_id)->recruiter_id;

        $existing_like = Likes::where('candidate_id', $recruiter_id)
            ->where('mission_id', $request->candidate_id)
            ->first();

        // If a reciprocal like exists, create a match
        if ($existing_like) {
            $match = Matchs::create([
                'candidate_id' => $request->candidate_id,
                'mission_id' => $request->mission_id,
                'match_time' => now(),
            ]);

            Log::info("Match found between Candidate {$request->candidate_id} and Mission {$request->mission_id}");
            return response()->json([
                'message' => 'Match found!',
                'match' => $match,
            ]);
        }

        return response()->json([
            'message' => 'Mission liked successfully, no match yet.',
        ], 201);
    }
}