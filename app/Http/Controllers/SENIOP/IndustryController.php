<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Industry;
use App\Models\Recruiter;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\Experiencecompaniess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class IndustryController extends Controller
{ 
    public function showIndustry(Request $request)
    {
        $industry = Industry::whereNotNull('name')->get(['name']);
        return response()->json($industry);
    }
}