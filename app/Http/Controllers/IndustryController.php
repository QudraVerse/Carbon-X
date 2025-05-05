<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Genralskills;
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
use Illuminate\Support\Str;

class IndustryController extends Controller
{
    public function export(Request $request)
    {
        $query = Industry::query();
    
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")
                  ->orWhere('en', 'LIKE', "%$search%")
                  ->orWhere('fr', 'LIKE', "%$search%")
                  ->orWhere('ar', 'LIKE', "%$search%");
            });
        }
    
        $industries = $query->get();
    
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="industries_export.csv"',
        ];
    
        $columns = ['ID', 'Industry Name'];
    
        $callback = function () use ($industries, $columns) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);
    
            foreach ($industries as $industry) {
                fputcsv($file, [
                    $industry->id,
                    $industry->name,
                ]);
            }
    
            fclose($file);
        };
    
        return Response::stream($callback, 200, $headers);
    }

        // Display a listing of the industries
        public function index(Request $request)
        {
            $query = Industry::query();
    
            // Search functionality
            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
    
            $industries = $query->paginate($request->input('per_page', 10)); // Default per page to 10
    
            return view('backend.industries.index', compact('industries'));
        }
    
        // Show the form for creating a new industry
        public function create()
        {
            return view('backend.industries.create');
        }
    
        // Store a newly created industry in storage
        public function store(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);
    
            Industry::create([
                'name' => $request->name,
            ]);
    
            return redirect()->route('industry.index')->with('success', 'Industry created successfully.');
        }
    
        // Show the form for editing the specified industry
        public function edit($id)
        {
            $industry = Industry::findOrFail($id);
            return view('backend.industries.edit', compact('industry'));
        }
    
        // Update the specified industry in storage
        public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);
    
            $industry = Industry::findOrFail($id);
            $industry->update([
                'name' => $request->name,
            ]);
    
            return redirect()->route('industry.index')->with('success', 'Industry updated successfully.');
        }
    
        // Remove the specified industry from storage
        public function destroy($id)
        {
            $industry = Industry::findOrFail($id);
            $industry->delete();
    
            return redirect()->route('industry.index')->with('success', 'Industry deleted successfully.');
        }
}