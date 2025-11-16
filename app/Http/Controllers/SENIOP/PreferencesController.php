<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\Preferences;
use App\Models\Mission;
use App\Models\User;
use App\Models\Recruiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PreferencesController extends Controller
{
    public function updatePreferences(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'temps_plein' => 'boolean',
            'temps_partiel' => 'boolean',
            'freelance' => 'boolean',
            'presencial' => 'boolean',
            'hybride' => 'boolean',
            'a_distance' => 'boolean',
            'commencer_immediatement' => 'boolean',
            'mobility' => 'boolean',
            'preavis' => 'nullable|string',
            'salarytemps_plein' => 'nullable|json',
            'salarytemps_partiel' => 'nullable|json',
            'salaryfreelance' => 'nullable|json',
            'currency' => 'nullable|string|max:3', // Validation for currency
        ]);

        try {
            // Log the request header
            Log::info('Authorization Header: ' . $request->header('Authorization'));

            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Find or create the preferences record for the user
            $preferences = Preferences::firstOrNew(['user_id' => $user->id]);

            // Assign values from validated data
            $preferences->temps_plein = $validatedData['temps_plein'];
            $preferences->temps_partiel = $validatedData['temps_partiel'];
            $preferences->freelance = $validatedData['freelance'];
            $preferences->presencial = $validatedData['presencial'];
            $preferences->hybride = $validatedData['hybride'];
            $preferences->a_distance = $validatedData['a_distance'];
            $preferences->commencer_immediatement = $validatedData['commencer_immediatement'];
            $preferences->mobility = $validatedData['mobility'];
            // Handle 'preavis' field
            if ($preferences->commencer_immediatement) {
                $preferences->preavis = null; // Set preavis to null if starting immediately
            } else {
                $preferences->preavis = $validatedData['preavis'] ?? null; // Otherwise, set from request
            }

            // Handle salary fields
            $preferences->salarytemps_plein = $validatedData['salarytemps_plein'];
            $preferences->salarytemps_partiel = $validatedData['salarytemps_partiel'];
            $preferences->salaryfreelance = $validatedData['salaryfreelance'];
            $preferences->currency = $validatedData['currency'];
            // Save the preferences
            $preferences->save();

            $user->addPreferences = 1;
            $user->save();


            return response()->json([
                'message' => 'Preferences updated successfully.',
                'preferences' => $preferences,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update preferences.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function addRecruiterPreferences(Request $request)
{
    // Validate the incoming request
    $validatedData = $request->validate([
        'temps_plein' => 'boolean',
        'temps_partiel' => 'boolean',
        'freelance' => 'boolean',
        'presencial' => 'boolean',
        'hybride' => 'boolean',
        'a_distance' => 'boolean',
        'commencer_immediatement' => 'boolean',
        'mobility' => 'boolean',
        'preavis' => 'nullable|string',
        'mission_id' => 'required|integer',
        'salarytemps_plein' => 'nullable|json',
        'salarytemps_partiel' => 'nullable|json',
        'salaryfreelance' => 'nullable|json',
        'currency' => 'nullable|string|max:3',
    ]);

    try {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Check if a preference already exists for this user and mission
        $preferences = Preferences::where('user_id', $user->id)
                                  ->where('mission_id', $validatedData['mission_id'])
                                  ->first();

        if (!$preferences) {
            $preferences = new Preferences();
            $preferences->user_id = $user->id;
            $preferences->mission_id = $validatedData['mission_id'];
        }

        // Set all fields (update or insert)
        $preferences->temps_plein = $validatedData['temps_plein'];
        $preferences->temps_partiel = $validatedData['temps_partiel'];
        $preferences->freelance = $validatedData['freelance'];
        $preferences->presencial = $validatedData['presencial'];
        $preferences->hybride = $validatedData['hybride'];
        $preferences->a_distance = $validatedData['a_distance'];
        $preferences->commencer_immediatement = $validatedData['commencer_immediatement'];
        $preferences->mobility = $validatedData['mobility'];
        $preferences->preavis = $validatedData['commencer_immediatement'] ? null : ($validatedData['preavis'] ?? null);
        $preferences->salarytemps_plein = $validatedData['salarytemps_plein'];
        $preferences->salarytemps_partiel = $validatedData['salarytemps_partiel'];
        $preferences->salaryfreelance = $validatedData['salaryfreelance'];
        $preferences->currency = $validatedData['currency'];

        $preferences->save();

        // Optional: Update user status
        $user->addPreferences = 1;
        $user->verification = 1;
        $user->save();

        return response()->json([
            'message' => 'Preferences saved successfully.',
            'preferences' => $preferences,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to save preferences.',
            'error' => $e->getMessage(),
        ], 500);
    }
}


    public function updateRecruiterPreferences(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'temps_plein' => 'boolean',
            'temps_partiel' => 'boolean',
            'freelance' => 'boolean',
            'presencial' => 'boolean',
            'hybride' => 'boolean',
            'a_distance' => 'boolean',
            'commencer_immediatement' => 'boolean',
            'mobility' => 'boolean',
            'preavis' => 'nullable|string',
            'mission_id' => 'nullable|integer', // Added validation for mission_id
            'salarytemps_plein' => 'nullable|json',
            'salarytemps_partiel' => 'nullable|json',
            'salaryfreelance' => 'nullable|json',
            'currency' => 'nullable|string|max:3', // Validation for currency
        ]);

        try {
            // Log the request header
            Log::info('Authorization Header: ' . $request->header('Authorization'));

            // Confirm the authenticated user
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Find or create the preferences record for the user
            $preferences = Preferences::firstOrNew(['user_id' => $user->id]);

            // Assign values from validated data
            $preferences->temps_plein = $validatedData['temps_plein'];
            $preferences->temps_partiel = $validatedData['temps_partiel'];
            $preferences->freelance = $validatedData['freelance'];
            $preferences->presencial = $validatedData['presencial'];
            $preferences->hybride = $validatedData['hybride'];
            $preferences->a_distance = $validatedData['a_distance'];
            $preferences->commencer_immediatement = $validatedData['commencer_immediatement'];
            $preferences->mobility = $validatedData['mobility'];
            // Handle 'preavis' field
            if ($preferences->commencer_immediatement) {
                $preferences->preavis = null; // Set preavis to null if starting immediately
            } else {
                $preferences->preavis = $validatedData['preavis'] ?? null; // Otherwise, set from request
            }
            $preferences->mission_id = $validatedData['mission_id'];

            // Handle salary fields
            $preferences->salarytemps_plein = $validatedData['salarytemps_plein'];
            $preferences->salarytemps_partiel = $validatedData['salarytemps_partiel'];
            $preferences->salaryfreelance = $validatedData['salaryfreelance'];
            $preferences->currency = $validatedData['currency'];

            // Save the preferences
            $preferences->save();

            $user->addPreferences = 1;
            $user->verification = 1;
            $user->save();

            return response()->json([
                'message' => 'Preferences updated successfully.',
                'preferences' => $preferences,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update preferences.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function updateUserPreferences(Request $request, $userId)
    {
        // Find the user
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Validate request
        $validated = $request->validate([
            'preferences' => 'required|array',
            'preferences.typesEmploi' => 'nullable|array',
            'preferences.modesTravail' => 'nullable|array',
            'preferences.commencerImmediatement' => 'nullable|string',
            'preferences.preavis' => 'nullable|string',
        ]);

        // Extract preferences
        $typesEmploi = $validated['preferences']['typesEmploi'] ?? [];
        $modesTravail = $validated['preferences']['modesTravail'] ?? [];

        // Find or create preferences for this user
        $preferences = Preferences::updateOrCreate(
            ['user_id' => $user->id],
            [
                // Employment types
                'temps_plein'   => $typesEmploi['temps_plein'] ?? 0,
                'temps_partiel' => $typesEmploi['temps_partiel'] ?? 0,
                'freelance'     => $typesEmploi['freelance'] ?? 0,

                // Work modes
                'presencial'    => $modesTravail['presencial'] ?? 0,
                'hybride'       => $modesTravail['hybride'] ?? 0,
                'a_distance'    => $modesTravail['a_distance'] ?? 0,

                // Other fields
                'commencer_immediatement' => ($validated['preferences']['commencerImmediatement'] ?? '') === 'Oui' ? 1 : 0,
                'preavis' => $validated['preferences']['preavis'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Preferences updated successfully',
            'preferences' => $preferences
        ]);
    }

}
