<?php

namespace App\Http\Controllers;


use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Tags;
use App\Models\Industry;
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

class CompaniesController extends Controller
{
    
    public function index()
    {
        $companies = Companies::latest()->get();
        $industries =  Industry::whereNotNull('name')->get(['name']);
        return view('backend.companies.index', compact('companies','industries',));
    }

    public function create() 
    {
        $industries =  Industry::whereNotNull('name')->get(['name']);
        return view('backend.companies.create', compact('industries',));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'logo' => 'nullable|image|max:2048',
        ]);

        $company = new Companies($request->all());

        if ($request->hasFile('logo')) {
            $company->logo = $request->file('logo')->store('logos', 'public');
        }

        $company->save();

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function edit($id)
    {
        $company = Companies::findOrFail($id);
        $industries =  Industry::whereNotNull('name')->get(['name']);
        return view('backend.companies.edit', compact('company','industries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'logo' => 'nullable|image|max:2048',
        ]);

        $company = Companies::findOrFail($id);
        $company->fill($request->except('logo'));

        if ($request->hasFile('logo')) {
            $company->logo = $request->file('logo')->store('logos', 'public');
        }

        $company->save();

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy($id)
    {
        Companies::destroy($id);
        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }
}