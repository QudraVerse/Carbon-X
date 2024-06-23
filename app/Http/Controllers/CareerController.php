<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
use App\Models\CareerCategories;
use App\Models\JobCategories;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // Add this line to import the Validator facade
use App\Models\Pagesstyle;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;


class CareerController extends Controller

{
    public function index()
    {
        $career = Career::all();
        return view('backend.career.career.index', compact('career'));

    } 
    public function create()
    {
        $careercategories = CareerCategories::all();
        $jobcategories = JobCategories::all(); // Adjust this line according to your actual category model
        return view('backend.career.career.create', compact('jobcategories','careercategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'status' => 'required|string',
            'time' => 'nullable|date',
            'is_job_offer' => 'boolean',
            'category_id' => 'required|exists:job_categories,id', // Ensure the job category exists
            'career_category_id' => 'required|exists:career_categories,id', // Ensure the career category exists
        ]);
    
        $career = new Career();
        $career->title = $request->title;
        $career->description = $request->description;
        $career->requirements = $request->requirements;
        $career->location = $request->location;
        $career->status = $request->status;
        $career->time = $request->time;
        $career->is_job_offer = $request->is_job_offer ? 1 : 0;
        $career->jobCategory_id = $request->category_id;
        $career->careerCategory_id = $request->career_category_id;
        $career->save();
    
        return redirect()->route('career.index')->with('success', 'career created successfully.');
    }

    public function edit($id)
    {
        $career = Career::findOrFail($id);
        $careercategories = CareerCategories::all();
        $jobcategories = JobCategories::all();
        return view('backend.career.career.edit', compact('career', 'jobcategories', 'careercategories'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'status' => 'required|string',
            'time' => 'nullable|date',
            'is_job_offer' => 'boolean',
            'category_id' => 'required|exists:job_categories,id',
            'career_category_id' => 'required|exists:career_categories,id',
        ]);

        $career = Career::findOrFail($id);
        $career->title = $request->title;
        $career->description = $request->description;
        $career->requirements = $request->requirements;
        $career->location = $request->location;
        $career->status = $request->status;
        $career->time = $request->time;
        $career->is_job_offer = $request->is_job_offer ? 1 : 0;
        $career->jobCategory_id = $request->category_id;
        $career->careerCategory_id = $request->career_category_id;
        $career->save();

        return redirect()->route('career.index')->with('success', 'career updated successfully.');
    }

    public function destroy($id)
    {
        $career = Career::findOrFail($id);
        $career->delete();
        return redirect()->route('career.index')->with('success', 'career deleted successfully.');
    }
}