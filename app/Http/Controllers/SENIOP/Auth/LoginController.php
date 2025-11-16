<?php

namespace App\Http\Controllers\SENIOP\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recruiter;
use App\Models\Candidat;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
            public function doLogin(Request $request)
        {
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                $user = Auth::user();

                // Generate a plain text token for the user
                $plainTextToken = $user->createToken('Seniop')->plainTextToken;

                 // Determine plan based on user type
                $plan = null;
                if ($user->accountType === 'candidat') {
                    $candidate = Candidat::where('user_id', $user->id)->first();
                    $plan = $candidate?->plan;
                } elseif ($user->accountType === 'recruiter') {
                    $recruiter = Recruiter::where('user_id', $user->id)->first();
                    $plan = $recruiter?->plan;
                }


                // Return user state information along with the token
                return response()->json([
                    'token' => $plainTextToken,
                    'userId' => $user->id,
                    'register' => $user->register,
                    'mobile' => $user->mobile,
                    'accountType' => $user->accountType,
                    'introduction' => $user->introduction,
                    'descriptionorgeneral' => $user->descriptionorgeneral,
                     'plan' => $plan,
                    'experienceormission' => $user->experienceormission,
                    'addPreferences' => $user->addPreferences,
                    'verification' => $user->verification,
                ], 201);
            }

            return response()->json(['error' => 'Invalid credentials'], 401);
        }


    public function loginWithLastUser(Request $request)
    {
        // Retrieve the latest user data (you can use any other logic if needed)
        $user = User::latest()->first();

        // Check if user exists
        if (!$user) {
            return response()->json(['error' => 'No user found'], 404);
        }

        // Use user's credentials for automatic login
        if (Auth::attempt(['email' => $user->email, 'password' => $user->password])) {
            // Generate token after successful login
            $token = Auth::user()->createToken('AppName')->plainTextToken;

            // Return the token
            return response()->json([
                'message' => 'Logged in successfully',
                'token' => $token,
            ], 200);
        }

        // If login fails, return an error
        return response()->json(['error' => 'Unauthorized'], 401);
    }
}
