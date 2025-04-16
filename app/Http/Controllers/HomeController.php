<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Candidat;
use App\Models\Companies;
use App\Models\Matchs;
use App\Models\Genralskills;
use App\Models\Mission;
use App\Models\Tags;
use App\Models\Likes;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Only count users where accountType is NOT 'candidat' AND NOT 'recruiter'
        $totalUsers = User::count();
    
        $recruiters = Recruiter::count();
        $candidates = Candidat::count();
        $matches = Matchs::count();
        $skills = Genralskills::count();
        $missions = Mission::count();
        $tags = Tags::count();
        $companies = Companies::count();
    
        // Count users where 'premium' is set to 1
        $usersWithPlans = User::where('premium', 1)->count();
    
        return view('backend.home.index', compact(
            'totalUsers', 'recruiters', 'candidates', 'matches', 'skills', 
            'missions', 'tags', 'companies', 'usersWithPlans'
        ));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('backend.services.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

    }
}
