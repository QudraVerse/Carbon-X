<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
use App\Models\CareerCategories;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Pagesstyle;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;


class CareerCategoryController extends Controller
{
    public function index()
    {
        $careerCategories = CareerCategories::all();
        return view('backend.career.career-categories.index', compact('careerCategories'));

    } 
        // Display the form to create a new career category
        public function create()
        {
            return view('backend.career.career-categories.create');
        }
          // Store a newly created career category in storage
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:active,inactive',
        ]);

        // Create a new career category instance
        $category = new CareerCategories();
        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->status = $request->input('status') ?? 'active'; // Adjust the default status as needed

        // Save the career category
        $category->save();

        return redirect()->route('career-categories.index')->with('success', 'career Category created successfully.');
    }

    public function edit($id)
    {
        $careerCategory = CareerCategories::findOrFail($id);
        return view('backend.career.career-categories.edit', compact('careerCategory'));
    }
    
    // Update the specified career category in storage
        public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|string|in:active,inactive',
            ]);

            // Find the career category by ID
            $category = CareerCategories::findOrFail($id);

            // Update the fields
            $category->name = $request->input('name');
            $category->description = $request->input('description');
            $category->status = $request->input('status');

            // Save the changes
            $category->save();

            return redirect()->route('career-categories.index')->with('success', 'career Category updated successfully.');
        }
        // Remove the specified career category from storage
        public function destroy($id)
        {
            // Find the career category by ID and delete it
            CareerCategories::findOrFail($id)->delete();

            return redirect()->route('career-categories.index')->with('success', 'career Category deleted successfully.');
        }

}