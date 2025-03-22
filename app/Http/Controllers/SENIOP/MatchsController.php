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

class MatchsController extends Controller

{
        // Get all matches for a specific candidate
        public function getMatchesForCandidate($candidate_id)
        {
            $matches = Matchs::where('candidate_id', $candidate_id)
                ->with('mission') // Eager load missions related to the match
                ->get();

            return response()->json([
                'matches' => $matches
            ]);
        }

        // Get all matches for a specific mission
        public function getMatchesForMission($mission_id)
        {
            $matches = Matchs::where('mission_id', $mission_id)
                ->with('candidate') // Eager load candidates related to the match
                ->get();

            return response()->json([
                'matches' => $matches
            ]);
        }
}