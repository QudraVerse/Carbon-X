<?php

namespace App\Http\Controllers\SENIOP\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;  // Add this line


class RegisterController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
{
    // Validation
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
    ]);

    // Database Insert
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->register = 1;
    $user->save();

    // Create the token for the user
    $token = $user->createToken('Seniop')->plainTextToken;

    // Return a JSON response with the token and user ID
    return response()->json([
        'token' => $token,
        'userId' => $user->id,
    ], 201);
}
    public function registernumber(Request $request)
    {
        $request->validate([
            'country_code' => 'required|string',
            'phone_number' => 'required|string',
        ]);


        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }
        // Concatenate country code and phone number
         $number = $request->country_code . $request->phone_number;
        // Update phone number
        $user->phone_number =  $number;
        $user->mobile = 1;
        $user->save();

        return response()->json(['message' => 'Phone number updated successfully.'], 200);
    }

    public function deleteAccount()
    {
        try {
            Log::info('Authorization Header: ' . request()->header('Authorization'));
    
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
    
            $user->delete();
            
            return response()->json(['message' => 'Account deleted successfully.'], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete Account.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
}
