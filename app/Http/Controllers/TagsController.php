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

    // Display a listing of the tags
    public function index(Request $request)
    {
        $query = Tags::query();

        // Search functionality
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $tags = $query->paginate($request->input('per_page', 10)); // Default per page to 10

        return view('backend.tags.index', compact('tags'));
    }

    // Show the form for creating a new tag
    public function create()
    {
        return view('backend.tags.create');
    }

    // Store a newly created tag in storage
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Tags::create([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully.');
    }

    // Show the form for editing the specified tag
    public function edit($id)
    {
        $tag = Tags::findOrFail($id);
        return view('backend.tags.edit', compact('tag'));
    }

    // Update the specified tag in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $tag = Tags::findOrFail($id);
        $tag->update([
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag updated successfully.');
    }

    // Remove the specified tag from storage
    public function destroy($id)
    {
        $tag = Tags::findOrFail($id);
        $tag->delete();

        return redirect()->route('tags.index')->with('success', 'Tag deleted successfully.');
    }
}