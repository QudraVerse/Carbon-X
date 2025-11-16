<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Skills;
use App\Models\skillscandidates;
use App\Models\Mission;
use App\Models\Recruiter;
use App\Models\Companies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class AddskillsController extends Controller
{
    public function addskills(Request $request)
{
    try {
        // Log the request header
        Log::info('Authorization Header: ' . $request->header('Authorization'));
        Log::info('Skills data: ', $request->input('skills'));

        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Retrieve the 'skills' array from the request
        $skills = $request->input('skills');  // Change from $request->skills

        if (!$skills) {
            return response()->json(['message' => 'No skills provided.'], 400);
        }

        // Loop through the skills and save each one
        foreach ($skills as $skillData) {
            $skill = new Skills();
            $skill->user_id = $user->id;
            $skill->name = $skillData['name'];  // Skill name
            $skill->level = $skillData['level'];  // Skill level
            $skill->category = $skillData['category'];
            $skill->save();
        }

        return response()->json([
            'message' => 'Skills added successfully.',
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to add skills.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function updateskills(Request $request)
{
    try {
        Log::info('Updating skills (replace all): ', $request->input('skills'));

        // Auth check
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $skills = $request->input('skills');

        if (!$skills || !is_array($skills)) {
            return response()->json(['message' => 'Invalid skills data.'], 400);
        }

        // 🔥 Delete all existing user skills first
        Skills::where('user_id', $user->id)->delete();

        // 🔁 Add all the new skills
        foreach ($skills as $skillData) {
            if (!isset($skillData['name']) || !isset($skillData['category'])) {
                return response()->json(['message' => 'Each skill must include name and category.'], 400);
            }

            $skill = new Skills();
            $skill->user_id = $user->id;
            $skill->name = $skillData['name'];
            $skill->level = $skillData['level'] ?? null;
            $skill->category = $skillData['category'];
            $skill->save();
        }

        return response()->json([
            'message' => 'Skills replaced successfully.',
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update skills.',
            'error' => $e->getMessage(),
        ], 500);
    }
}





public function addSkillspermission(Request $request)
{
    try {
        // Log Authorization Header
        Log::info('Authorization Header: ' . $request->header('Authorization'));

        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Log the full request body
        Log::info('Received request data:', $request->all());

        // Retrieve the 'skills' array from the request
        $skills = $request->input('skills');  
        if (!$skills) {
            Log::error('No skills provided in request.');
            return response()->json(['message' => 'No skills provided.'], 400);
        }

        // Loop through and save each skill
        foreach ($skills as $skillData) {
            Log::info('Processing skill:', $skillData);
            
            $skill = new Skills();
            $skill->user_id = $user->id;
            $skill->name = $skillData['name'] ?? null;
            $skill->level = $skillData['level'] ?? null;
            $skill->category = $skillData['category'] ?? null;
            $skill->mission_id = $skillData['mission_id'] ?? null;
            
            $skill->save();
        }

        return response()->json([
            'message' => 'Skills added successfully.',
        ], 201);
    } catch (\Exception $e) {
        Log::error('Error adding skills: ' . $e->getMessage());
        return response()->json([
            'message' => 'Failed to add skills.',
            'error' => $e->getMessage(),
        ], 500);
    }
}


public function addSkillsmission(Request $request)
{
    try {
        // Log the request header
        Log::info('Authorization Header: ' . $request->header('Authorization'));
        Log::info('Skills data: ', $request->input('skills'));

        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Retrieve the 'skills' array from the request
        $skills = $request->input('skills');  // Change from $request->skills

        if (!$skills) {
            return response()->json(['message' => 'No skills provided.'], 400);
        }

        // Loop through the skills and save each one
        foreach ($skills as $skillData) {
            $skill = new Skills();
            $skill->user_id = $user->id;
            $skill->name = $skillData['name'];  // Skill name
            $skill->level = $skillData['level'];  // Skill level
            $skill->category = $skillData['category'];
            $skill->save();
        }

        return response()->json([
            'message' => 'Skills added successfully.',
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to add skills.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    
}
