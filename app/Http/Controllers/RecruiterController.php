<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator; // Add this line to import the Validator facade
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Tags;
use App\Models\Industry;
use App\Models\Citys;
use App\Models\Preferences;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;  // Add this line
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use App\Models\Pagesstyle;

class RecruiterController extends Controller
{
  /**
     * Display a listing of recruiters.
     */
    public function index()
    {
        $recruiters = Recruiter::with('user')->get();// Or use pagination if the list is large
        return view('backend.recruiters.index', compact('recruiters'));
    }

    /**
     * Show the form for creating a new recruiter.
     */
    public function create()
    {
        $companies = Companies::whereNotNull('company_name')->get(['id', 'company_name']);
        $industries =  Industry::whereNotNull('name')->get(['name']);
        $locations = Citys::whereNotNull('name')->get(['name']);
        $type_companies = [
            "Entreprise Individuelle (EI)",
            "Société en Nom Collectif (SNC)",
            "Société à Responsabilité Limitée (SARL)",
            "Société Anonyme (SA)",
            "Société par Actions Simplifiée (SAS)",
            "Association à but non lucratif",
            "Coopérative",
            "Franchise",
            "Entreprise Publique"
        ];
        

        return view('backend.recruiters.create', compact('companies', 'industries', 'locations', 'type_companies'));
    }

    /**
     * Store a newly created recruiter in storage.
     */
    public function store(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone_number' => 'nullable|string',
            'location' => 'required|string',
            'registration_date' => 'required|date',
            'industrie' => 'required|string',
            'type_company' => 'required|string',
            'company_id' => 'required|exists:companies,id',
            'ice' => 'nullable|string',
        ]);
           
        try {
            // Log the request data to check if everything is correct
            Log::info('Store recruiter request:', $request->all());
    
            // Create the recruiter user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone_number' => $request->phone_number,
                'accountType' => 'recruiter',
                'register' => 1,
                'mobile' => 1,
                'introduction' => 1,
                'descriptionorgeneral' => 1,
                'experienceormission' => 0,
                'addPreferences' => 0,
                'verification' => 0,
                'premium' => 0,
            ]);
    
            // Log the created user data
            Log::info('User created successfully:', ['user_id' => $user->id]);
    
            // Create the recruiter profile
            $recruiter = new Recruiter();
            $recruiter->user_id = $user->id;
            $recruiter->location = $request->location;
            $recruiter->phone_number = $request->phone_number;
            $recruiter->registration_date = $request->registration_date;
            $recruiter->industrie = $request->industrie;
            $recruiter->type_company = $request->type_company; 
            $recruiter->company_id = $request->company_id;
            $recruiter->ice = $request->ice;
            $recruiter->last_login = now();
            $recruiter->save();
    
            // Log the recruiter profile creation
            Log::info('Recruiter profile created successfully:', ['recruiter_id' => $recruiter->id]);
    
            // Redirect to the recruiters index with success
            return redirect()->route('recruiters.index')->with('success', 'Recruiter created successfully.');
        } catch (\Exception $e) {
            // Log the error to help debug
            
            Log::error('Error creating recruiter:', ['error' => $e->getMessage()]);
            
            // Redirect back with the error message
            return redirect()->route('recruiters.create')->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Show the form for editing the specified recruiter.
     */
    public function edit($id)
    {
        $recruiter = Recruiter::with('user')->findOrFail($id);
        $companies = Companies::whereNotNull('company_name')->get(['id', 'company_name']);
        $industries = Industry::whereNotNull('name')->get(['name']);
        $locations = Citys::whereNotNull('name')->get(['name']);
        $type_companies = [
            "Entreprise Individuelle (EI)",
            "Société en Nom Collectif (SNC)",
            "Société à Responsabilité Limitée (SARL)",
            "Société Anonyme (SA)",
            "Société par Actions Simplifiée (SAS)",
            "Association à but non lucratif",
            "Coopérative",
            "Franchise",
            "Entreprise Publique"
        ];
    
        return view('backend.recruiters.edit', compact('recruiter', 'companies', 'industries', 'locations', 'type_companies'));
    }

    /**
     * Update the specified recruiter in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id, // Allow the same email for the current user
            'phone_number' => 'nullable|string',
            'location' => 'required|string',
            'registration_date' => 'required|date',
            'industrie' => 'required|string',
            'type_company' => 'required|string',
            'company_id' => 'required|exists:companies,id',
            'ice' => 'nullable|string',
        ]);
    
        try {
            $recruiter = Recruiter::findOrFail($id);
            $user = $recruiter->user;
    
            // Update user data only if email is different
            $user->name = $request->name;
    
            if ($user->email !== $request->email) {
                $user->email = $request->email;
            }
    
            // Update password if provided
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
    
            $user->phone_number = $request->phone_number;
            $user->save();
    
            // Update recruiter data
            $recruiter->location = $request->location;
            $recruiter->phone_number = $request->phone_number;
            $recruiter->registration_date = $request->registration_date;
            $recruiter->industrie = $request->industrie;
            $recruiter->type_company = $request->type_company;
            $recruiter->company_id = $request->company_id;
            $recruiter->ice = $request->ice;
            $recruiter->save();
    
            return redirect()->route('recruiters.index')->with('success', 'Recruiter updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating recruiter:', ['error' => $e->getMessage()]);
            return redirect()->back()->withErrors(['error' => 'An error occurred: ' . $e->getMessage()]);
        }
    }
    
    

    /**
     * Remove the specified recruiter from storage.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $recruiter = Recruiter::findOrFail($id);
    
            if ($recruiter->user) {
                $recruiter->user->delete();
            }
    
            $recruiter->delete();
        });
    
        return redirect()->route('recruiters.index')
            ->with('success', 'Recruiter and associated user deleted successfully.');
    }
    
}
