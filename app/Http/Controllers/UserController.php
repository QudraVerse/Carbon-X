<?php

namespace App\Http\Controllers;


use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Candidat;
use App\Models\Skills;
use App\Models\Tags;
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

class UserController extends Controller
{
    public function export(Request $request)
    {
        $query = User::whereNull('accountType'); // Filter for accountType null
    
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
    
        $users = $query->get(['id', 'name', 'email', 'super_user']);
    
        $csvData = [];
        $csvData[] = ['ID', 'Name', 'Email', 'Super Admin'];
    
        foreach ($users as $user) {
            $csvData[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->super_user ? 'Yes' : 'No'
            ];
        }
    
        $filename = 'users_export_' . now()->format('Ymd_His') . '.csv';
    
        $handle = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
    
        return Response::stream(function () use ($handle) {
            fpassthru($handle);
        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
        ]);
    }
    public function index(Request $request)
    {
        $query = User::whereNull('accountType');
    
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
    
        $perPage = $request->input('per_page', 10);
        $users = $query->paginate($perPage);
    
        return view('backend.users.index', compact('users'));
    }


    public function create()
    {
        return view('backend.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'super_user' => 'nullable|boolean'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'super_user' => NULL,
            'super_user' => $request->super_user ?? 0,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('backend.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'super_user' => 'nullable|boolean'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->super_user = $request->super_user ?? 0;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }


    public function userPlanIndex(Request $request)
    {
        // Initialize the query for users
        $query = User::whereNotNull('accountType')
                    ->where('super_user', 0);
        
        // Search functionality
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Paginate the results based on the 'per_page' parameter, default to 10
        $users = $query->paginate($request->input('per_page', 10));

        // Fetch the plans for Candidat users
        $candidatPlans = Candidat::whereIn('user_id', $users->pluck('id'))->pluck('plan', 'user_id');

        // Fetch the plans for Recruiter users
        $recruiterPlans = Recruiter::whereIn('user_id', $users->pluck('id'))->pluck('plan', 'user_id');
        
        // Return the view with the necessary data
        return view('backend.users.userplanindex', compact('users', 'candidatPlans', 'recruiterPlans'));
    }

        
    //  userPlanEdit

    public function userPlanEdit($id)
    {
        $user = User::findOrFail($id);
        $planOptions = [];
        $planData = [];
    
        if ($user->accountType === 'candidat') {
            $planOptions = ['acces_limite', 'premium'];
            $candidat = Candidat::where('user_id', $user->id)->first();
    
            $planData = [
                'acces_limite' => [
                    'swipes' => $candidat->swipes_acces_limite,
                    'messages_directs' => $candidat->messages_directs_acces_limite,
                ],
                'premium' => [
                    'swipes' => $candidat->swipes_acces_premium,
                    'messages_directs' => $candidat->messages_directs_premium,
                ]
            ];
        } elseif ($user->accountType === 'recruiter') {
            $planOptions = ['acces_limite', 'basic', 'premium'];
            $recruiter = Recruiter::where('user_id', $user->id)->first();
    
            $planData = [
                'acces_limite' => [
                    'swipes' => $recruiter->swipes_acces_limite,
                    'messages_directs' => $recruiter->messages_directs_acces_limite,
                ],
                'basic' => [
                    'swipes' => $recruiter->swipes_acces_basic,
                    'messages_directs' => $recruiter->messages_directs_basic,
                ],
                'premium' => [
                    'swipes' => $recruiter->swipes_acces_premium,
                    'messages_directs' => $recruiter->messages_directs_premium,
                ]
            ];
        }
    
        return view('backend.users.userplanedit', compact('user', 'planOptions', 'planData'));
    }
    
    // Inside UserController

    public function userPlanUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'plan' => 'required|string',
            'messages_directs' => 'required|string',
            'swipes' => 'required|string',
        ]);
        
        // ✅ Only update premium in User table
        $user->premium = $request->has('premium') ? 1 : 0;
        $user->save();
        
        // ✅ Update plan fields in related table based on user type (candidat or recruiter)
        if ($user->accountType === 'candidat') {
            $candidat = Candidat::where('user_id', $user->id)->first();
            if ($candidat) {
                // Update plan-specific fields for candidat
                if ($request->plan === 'acces_limite') {
                    $candidat->swipes_acces_limite = $request->swipes;
                    $candidat->messages_directs_acces_limite = $request->messages_directs;
                } elseif ($request->plan === 'premium') {
                    $candidat->swipes_acces_premium = $request->swipes;
                    $candidat->messages_directs_premium = $request->messages_directs;
                }
                $candidat->save();
            }
        } elseif ($user->accountType === 'recruiter') {
            $recruiter = Recruiter::where('user_id', $user->id)->first();
            if ($recruiter) {
                // Update plan-specific fields for recruiter
                if ($request->plan === 'acces_limite') {
                    $recruiter->swipes_acces_limite = $request->swipes;
                    $recruiter->messages_directs_acces_limite = $request->messages_directs;
                } elseif ($request->plan === 'basic') {
                    $recruiter->swipes_acces_basic = $request->swipes;
                    $recruiter->messages_directs_basic = $request->messages_directs;
                } elseif ($request->plan === 'premium') {
                    $recruiter->swipes_acces_premium = $request->swipes;
                    $recruiter->messages_directs_premium = $request->messages_directs;
                }
                $recruiter->save();
            }
        }
        
        return redirect()->route('userplanindex')->with('success', 'User plan updated successfully.');
    }
    
    

}