<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Companies;
use App\Models\Recruiter;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\Experiencecompaniess;
use App\Models\Genralskills;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class GenralskillsController extends Controller
{
    public function showGenralskills(Request $request)
    {
        // Fetch skills with both 'name' and 'category' columns
        $genralskills = Genralskills::whereNotNull('name')
            ->get(['name', 'category']);
    
        return response()->json($genralskills);
    }
    
public function ADDGeneralSkills(Request $request)
{
    // Validate input
    $request->validate([
        'name' => 'required|string|max:255|unique:genralskills,name',
        'category' => 'required|in:Competences_Techniques,Comportement,Competences_Psycho_Socio,Competences_Linguistiques',
    ]);

    // Create new skill
    $skill = new Genralskills();
    $skill->name = $request->input('name');
    $skill->category = $request->input('category');
    $skill->save();

    return response()->json($skill, 201);
}

    


    
}