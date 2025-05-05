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
use Illuminate\Support\Facades\Response;

class CompaniesController extends Controller
{
    public function export(Request $request)
    {
        // Query with filtering based on the search
        $query = Companies::query();
    
        // Filter by search (company name or industry)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('company_name', 'LIKE', "%$search%")
                  ->orWhere('industry', 'LIKE', "%$search%");
        }
    
        // Fetch companies with the current filter
        $companies = $query->get();
    
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="companies_export.csv"',
        ];
    
        $columns = ['ID', 'Logo', 'Company Name', 'Industry', 'Description'];
    
        $callback = function () use ($companies, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
    
            foreach ($companies as $company) {
                fputcsv($file, [
                    $company->id,
                    $company->logo ? asset('storage/app/public/' . $company->logo) : 'No Logo', // Include the logo URL or default text
                    $company->company_name,
                    $company->industry,
                    $company->description,
                ]);
            }
    
            fclose($file);
        };
    
        return Response::stream($callback, 200, $headers);
    }
    public function index(Request $request)
    {
        $query = Companies::latest();
    
        // Optional: search by name or description
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('company_name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
    
        $perPage = $request->input('per_page', 10); // default to 10
        $companies = $query->paginate($perPage);
    
        $industries = Industry::whereNotNull('name')->get(['name']);
    
        return view('backend.companies.index', compact('companies', 'industries'));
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