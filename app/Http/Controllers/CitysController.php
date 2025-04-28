<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Citys;
use App\Models\Recruiter;
use App\Models\Skills;
use App\Models\Preferences;
use App\Models\Experiencecompaniess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line

class CitysController extends Controller
{ 
    public function showCitys(Request $request)
    {
        $citys = Citys::whereNotNull('name')->get(['name']);
        return response()->json($citys);
    }
    
    public function index(Request $request)
    {
        $query = Citys::query();
    
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
    
        $citys = $query->paginate($request->input('per_page', 10)); // Default 10
    
        return view('backend.citys.index', compact('citys'));
    }
    
    
    public function create()
    {
        return view('backend.citys.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        Citys::create([
            'name' => $request->name,
            'country' => 1, // <- Here we set a static default country value
        ]);
    
        return redirect()->route('citys.index')->with('success', 'City created successfully.');
    }
    
    public function edit($id)
    {
        $city = Citys::findOrFail($id);
        return view('backend.citys.edit', compact('city'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        $city = Citys::findOrFail($id);
        $city->update([
            'name' => $request->name,
        ]);
    
        return redirect()->route('citys.index')->with('success', 'City updated successfully.');
    }
    
    public function destroy($id)
    {
        $city = Citys::findOrFail($id);
        $city->delete();
    
        return redirect()->route('citys.index')->with('success', 'City deleted successfully.');
    }
    
}