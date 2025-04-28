<?php

namespace App\Http\Controllers;


use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Genralskills;
use App\Models\Tags;
use App\Models\Preferences;
use App\Models\likes;
use App\Models\Matchs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line
use App\Models\Pagesstyle;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // Add this line to import the Validator facade

class GenralskillsController extends Controller
{
    public function index(Request $request)
    {
        $query = Genralskills::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->get('per_page', 10);
        $genralskills = $query->paginate($perPage);

        return view('backend.genralskills.index', compact('genralskills'));
    }


   // Create - Show the form to create a new skill
   public function create()
   {
       $categories = [
           'Competences_Techniques' => 'Competences Techniques',
           'Comportement' => 'Comportement',
           'Competences_Psycho_Socio' => 'Competences Psycho Socio',
           'Competences_Linguistiques' => 'Competences Linguistiques'
       ];

       return view('backend.genralskills.create', compact('categories'));
   }

   // Store - Save a new skill to the database
   public function store(Request $request)
   {
       $request->validate([
           'name' => 'required|string|max:255',
           'category' => 'required|string|in:Competences_Techniques,Comportement,Competences_Psycho_Socio,Competences_Linguistiques',
           'en' => 'required|string|max:255',
           'fr' => 'required|string|max:255',
           'ar' => 'required|string|max:255',
       ]);

       Genralskills::create($request->all());

       return redirect()->route('genralskills.index')->with('success', 'General Skill created successfully!');
   }

   // Edit - Show the form to edit a skill
   public function edit($id)
   {
       $genralskill = Genralskills::findOrFail($id);
       $categories = [
           'Competences_Techniques' => 'Competences Techniques',
           'Comportement' => 'Comportement',
           'Competences_Psycho_Socio' => 'Competences Psycho Socio',
           'Competences_Linguistiques' => 'Competences Linguistiques'
       ];

       return view('backend.genralskills.edit', compact('genralskill', 'categories'));
   }

   // Update - Update the skill in the database
   public function update(Request $request, $id)
   {
       $request->validate([
           'name' => 'required|string|max:255',
           'category' => 'required|string|in:Competences_Techniques,Comportement,Competences_Psycho_Socio,Competences_Linguistiques',
           'en' => 'required|string|max:255',
           'fr' => 'required|string|max:255',
           'ar' => 'required|string|max:255',
       ]);

       $genralskill = Genralskills::findOrFail($id);
       $genralskill->update($request->all());

       return redirect()->route('genralskills.index')->with('success', 'General Skill updated successfully!');
   }

   // Destroy - Delete a skill
   public function destroy($id)
   {
       Genralskills::destroy($id);
       return redirect()->route('genralskills.index')->with('success', 'General Skill deleted successfully!');
   }
}