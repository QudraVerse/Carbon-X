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
    public function index()
    {
        $skills = Genralskills::all();
        return view('backend.genralskills.index', compact('skills'));
    }

    public function create()
    {
        return view('backend.genralskills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Genralskills::create([
            'name' => $request->name,
        ]);

        return redirect()->route('genralskills.index')->with('success', 'Skill added successfully!');
    }

    public function edit($id)
    {
        $skill = Genralskills::findOrFail($id);
        return view('backend.genralskills.edit', compact('skill'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $skill = Genralskills::findOrFail($id);
        $skill->update([
            'name' => $request->name,
        ]);

        return redirect()->route('genralskills.index')->with('success', 'Skill updated successfully!');
    }

    public function destroy($id)
    {
        $skill = Genralskills::findOrFail($id);
        $skill->delete();

        return redirect()->route('genralskills.index')->with('success', 'Skill deleted successfully!');
    }
}