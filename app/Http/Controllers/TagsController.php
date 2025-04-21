<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tags;
use App\Models\Recruiter;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\Experiencecompaniess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class TagsController extends Controller
{ 
    public function showTags(Request $request)
    {
        $tags = Tags::whereNotNull('name')->get(['name']);
        return response()->json($tags);
    }

    public function index()
    {
        $industries = Tags::all();
        return view('backend.tags.index', compact('industries'));
    }

    public function create()
    {
        return view('backend.tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:industries,name',
        ]);

        Tags::create(['name' => $request->name]);

        return redirect()->route('tags.index')->with('success', 'tags created successfully.');
    }

    public function edit($id)
    {
        $tags = Tags::findOrFail($id);
        return view('backend.tags.edit', compact('tags'));
    }

    public function update(Request $request, $id)
    {
        $tags = Tags::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:industries,name,' . $tags->id,
        ]);

        $tags->update(['name' => $request->name]);

        return redirect()->route('tags.index')->with('success', 'tags updated successfully.');
    }

    public function destroy($id)
    {
        $tags = Tags::findOrFail($id);
        $tags->delete();

        return redirect()->route('tags.index')->with('success', 'tags deleted successfully.');
    }

}