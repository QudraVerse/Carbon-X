<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Companies;
use App\Models\Recruiter;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\Experiencecompaniess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class CompaniesController extends Controller
{
    public function showCompanies(Request $request)
    {
        $companies = Companies::whereNotNull('company_name')->get(['company_name']);
        return response()->json($companies);
    }
    


    public function createRecruteurProfile(Request $request)
{
    // Validate input data
    $request->validate([
        'company_name' => 'required|string|max:255',
        'description' => 'required|string|max:240', // Ensure it's a string, not a date
        'logo' => 'required|file|mimes:jpg,png,jpeg|max:2048',
    ]);

    // Log the request header
    Log::info('Authorization Header: ' . $request->header('Authorization'));

    // Confirm the authenticated user
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    // Check if the company already exists
    $existingCompany = Companies::where('company_name', $request->company_name)->first();

    if ($existingCompany) {
        // Use the existing company's ID
        $companyId = $existingCompany->id;
    } else {
        // Create a new company record
        $newCompany = new Companies();
        $newCompany->user_id = $user->id;
        $newCompany->company_name = $request->company_name;
        $newCompany->description = $request->description;

        // Handle profile photo upload
        if ($request->hasFile('logo')) {
            $filePath = $request->file('logo')->store('logos', 'public');
            $newCompany->logo = $filePath;
        }

        $newCompany->save();
        $companyId = $newCompany->id;
    }

    // Create a new recruiter profile
    $recruiter = new Recruiter();
    $recruiter->user_id = $user->id;
    $recruiter->company_id = $companyId;
    $recruiter->save();
    
    $user->accountType = "recruiter";
    $user->introduction = 1;
    $user->save();
    // Return response with success message
    return response()->json(['message' => 'Profile updated successfully.'], 200);
}

    
}