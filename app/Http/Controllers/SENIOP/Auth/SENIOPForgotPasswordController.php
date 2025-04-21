<?php

namespace App\Http\Controllers\SENIOP\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Mail\ForgotPasswordMail;
use Illuminate\Support\Facades\Mail;

/**
 * Controller for handling SENIOP forgot password flow.
 */
class SENIOPForgotPasswordController extends Controller
{
    /**
     * Validate the 6-digit code sent to email or phone.
     */
   public function validatecode(Request $request)
    {
        $request->validate([
            'email_or_phone' => 'required',
            'code' => 'required|digits:6',
        ]);
    
        $identifier = $request->email_or_phone;
        $storedCode = get_verification_code($identifier); // Retrieve the stored code
    
        Log::info("Stored Code: $storedCode, Received Code: " . $request->code); // Debugging line
    
        if (!$storedCode || $storedCode != $request->code) {
            Log::info("Code validation failed. Stored: $storedCode, Received: " . $request->code);
            return response()->json(['message' => 'Code invalide ou expiré.'], 400);
        }
    
        // User found by email or phone
        $user = User::where('email', $identifier)
                    ->orWhere('phone_number', $identifier)
                    ->first();
    
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé.'], 404);
        }
    
        // Clear the stored code after validation
        clear_verification_code($identifier);
    
        return response()->json(['message' => 'Code validé avec succès.'], 201);
    }


    /**
     * Send verification code to email or phone.
     */
    public function validationemail(Request $request)
    {
        // Validate the input to ensure either email or phone number is provided
        $request->validate([
            'email_or_phone' => 'required',
        ]);
    
        // Get the identifier (either email or phone) from the request
        $identifier = $request->email_or_phone;
    
        // Check if the user exists with either the provided email or phone number
        $user = User::where('email', $identifier)
                    ->orWhere('phone_number', $identifier)
                    ->first();
    
        // If user is not found, return a 404 error
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé.'], 404);
        }
    
        // Generate a 6-digit random verification code
        $code = rand(100000, 999999);
    
        // Store the code using a helper function (ensure this is implemented elsewhere)
        store_verification_code($identifier, $code);
    
        // Send an email if the identifier is an email address
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            Mail::raw("Votre code de vérification est : $code", function ($message) use ($identifier) {
                $message->to($identifier)
                        ->subject('Code de vérification');
            });
        } else {
            // If it's a phone number, send an SMS (logic not implemented here)
            Log::info("SMS envoyé à $identifier: Code = $code");
        }
    
        // Return a success response
        return response()->json(['message' => 'Code envoyé avec succès.'], 200);
    }


    /**
     * Send a new randomly generated password to the user via email.
     */
    public function forgetpassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé.'], 404);
        }

        $plainPassword = Str::random(8);
        $user->password = Hash::make($plainPassword);
        $user->save();

        Mail::to($user->email)->send(new ForgotPasswordMail($user->email, $plainPassword));

        return response()->json(['message' => 'Mot de passe envoyé avec succès.'], 201);
    }

    /**
     * Reset password using Laravel's built-in token flow.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }
}
