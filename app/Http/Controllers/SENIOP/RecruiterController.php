<?php

namespace App\Http\Controllers\SENIOP;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\Companies;
use App\Models\Preferences;
use App\Models\Skills;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;  // Add this line
use Illuminate\Support\Facades\Auth;

class RecruiterController extends Controller
{


    public function Rupdateswipnumber(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) return response()->json(['error' => 'Unauthorized'], 401);

            $user = User::find($userId);
            if (!$user) return response()->json(['error' => 'User not found'], 404);

            $recruiter = Recruiter::where('user_id', $userId)->first();
            if (!$recruiter) return response()->json(['error' => 'Recruiter not found'], 404);

            $plans = [
                'acces_limite' => 'swipes_acces_limite',
                'basic' => 'swipes_acces_basic',
                'premium' => 'swipes_acces_premium',
            ];

            if (!isset($plans[$recruiter->plan])) {
                return response()->json(['error' => 'Invalid plan type'], 400);
            }

            $fieldToUpdate = $plans[$recruiter->plan];
            $recruiter->$fieldToUpdate = $request->input('remaining_swipes');
            $recruiter->save();

            return response()->json(['message' => 'Swipe count updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error', 'details' => $e->getMessage()], 500);
        }
    }

    public function getRecruiterPLAN(Request $request)
    {
            try {
                // Get the authenticated user's ID
                $userId = Auth::id();
                if (!$userId) {
                    return response()->json(['error' => 'Unauthorized'], 401); // Debug unauthorized access
                }

                // Fetch User
                $user = User::find($userId);
                if (!$user) {
                    return response()->json(['error' => 'User not found'], 404);
                }

                // Fetch Recruiter details
                $recruiter = Recruiter::where('user_id', $userId)->first();
                if (!$recruiter) {
                    return response()->json(['error' => 'Recruiter not found'], 404);
                }

                // Define the plan attributes dynamically
                $plans = [
                    'acces_limite' => ['messages_directs' => 'messages_directs_acces_limite', 'swipes' => 'swipes_acces_limite'],
                    'basic'        => ['messages_directs' => 'messages_directs_basic', 'swipes' => 'swipes_acces_basic'],
                    'premium'      => ['messages_directs' => 'messages_directs_premium', 'swipes' => 'swipes_acces_premium'],
                ];

                // Check if the plan exists
                if (!isset($plans[$recruiter->plan])) {
                    return response()->json(['error' => 'Invalid plan type'], 400);
                }

                // Dynamically build response
                $planData = $plans[$recruiter->plan];

                $response = [
                    'plan' => $recruiter->plan,
                    'messages_directs' => (int)$recruiter->{$planData['messages_directs']},
                    'swipes' => (int)$recruiter->{$planData['swipes']},
                ];

                return response()->json($response, 200);

            } catch (\Exception $e) {
                // Log the exception
                Log::error("Error in getRecruiterPLAN: " . $e->getMessage());

                return response()->json(['error' => 'Server Error', 'message' => $e->getMessage()], 500);
            }
    }



        public function getRecruiterData(Request $request)
        {
            try {
                // In RecruiterController's getRecruiterData method
                $userId = Auth::id();
                if (!$userId) {
                    return response()->json(['error' => 'Unauthorized'], 401); // Debug unauthorized access
                }

                $user = User::find($userId);

                // Fetch Recruiter details
                $recruiter = Recruiter::where('user_id', $userId)->first();

                if (!$recruiter) {
                    return response()->json(['error' => 'Recruiter not found'], 404);
                }

                // Fetch companies associated with the recruiter
                $company = $recruiter->company;

                // Fetch candidate preferences
                $preferences = Preferences::where('user_id', $userId)->first();
                        // Fetch candidate preferences as a list
                $preferencess = Preferences::where('user_id', $userId)->get();

                // Fetch skills categorized by their type
                $skills = [
                    'Compétences Techniques' => Skills::where('user_id', $userId)
                                                        ->where('category', 'Competences_Techniques')
                                                        ->get(['name', 'level', 'category', 'mission_id']),
                    'Comportement' => Skills::where('user_id', $userId)
                                            ->where('category', 'Comportement')
                                            ->get(['name', 'level', 'category', 'mission_id']),
                    'Compétences Psycho-Socio' => Skills::where('user_id', $userId)
                                                        ->where('category', 'Competences_Psycho_Socio')
                                                        ->get(['name', 'level', 'category', 'mission_id']),
                    'Compétences Linguistiques' => Skills::where('user_id', $userId)
                                                        ->where('category', 'Competences_Linguistiques')
                                                        ->get(['name', 'level', 'category', 'mission_id']),
                ];

                return response()->json([
                    'user' => $user,
                    'recruiter' => $recruiter,
                    'company' => $company,
                    'preferences' => $preferences,
                    'preferencess' => $preferencess,
                    'skills' => $skills, // Add skills data to the response
                ]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }




    public function createGeneral(Request $request)
    {
        // Validate input data
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'registration_date' => 'required|date',
            'industrie' => 'required|string|max:255',
            'type_company' => 'required|string|max:255',
            'ice' => 'required|string|max:50',
            'social_media' => 'required|json',
        ]);

        // Log the authorization header for debugging
        Log::info('Authorization Header: ' . $request->header('Authorization'));

        // Confirm the authenticated user
        $user = auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Find the recruiter's record for the authenticated user
        $recruiter = Recruiter::where('user_id', $user->id)->first();

        if (!$recruiter) {
            return response()->json(['message' => 'Recruiter profile not found.'], 404);
        }

        // Update the recruiter's details
        $recruiter->location = $validated['location'];
        $recruiter->registration_date = $validated['registration_date'];
        $recruiter->industrie = $validated['industrie'];
        $recruiter->type_company = $validated['type_company'];
        $recruiter->ice = $validated['ice'];
        $recruiter->social_media = $validated['social_media'];
        $recruiter->last_login = now(); // Update last login time

        // Save the updated recruiter record
        $recruiter->save();

        $user->descriptionorgeneral = 1;
        $user->save();

        // Return success response
        return response()->json(['message' => 'Recruiter profile updated successfully.'], 200);
    }


 public function updatePlan(Request $request, $userId, $plan)
 {
     try {
         $authUserId = Auth::id();
         if (!$authUserId) {
             return response()->json(['error' => 'Unauthorized'], 401);
         }

         // Validate plan
         if (!in_array($plan, ['premium', 'basic'])) {
             return response()->json([
                 'success' => false,
                 'error' => 'Invalid plan type. Must be "premium" or "basic"'
             ], 400);
         }

         // Find recruiter by user_id
         $recruiter = Recruiter::where('user_id', $userId)->first();

         if (!$recruiter) {
             return response()->json(['error' => 'Recruiter not found'], 404);
         }

         // Update recruiter plan
         $recruiter->plan = $plan;
         $recruiter->date_payement = now();
         $recruiter->save();

         // Update user premium field
         $user = User::find($userId);
         if ($user) {
             $user->premium = ($plan === 'premium') ? 1 : 0;
             $user->save();
         }

         return response()->json([
             'success' => true,
             'message' => "Recruiter plan updated to {$plan} successfully",
             'recruiter' => [
                 'id' => $recruiter->id,
                 'user_id' => $recruiter->user_id,
                 'plan' => $recruiter->plan,
                 'date_payement' => $recruiter->date_payement,
                 'location' => $recruiter->location,
                 'company_id' => $recruiter->company_id,
             ]
         ], 200);

     } catch (\Exception $e) {
         Log::error('Error updating recruiter plan: ' . $e->getMessage());
         return response()->json([
             'success' => false,
             'error' => 'Failed to update recruiter plan',
             'message' => $e->getMessage()
         ], 500);
     }
 }

 public function updateGeneralInfo(Request $request)
 {
     try {
         $userId = Auth::id();
         if (!$userId) {
             return response()->json(['error' => 'Unauthorized'], 401);
         }

         // Validate fields
         $validated = $request->validate([
             'name' => 'nullable|string|max:255',
             'company_name' => 'nullable|string|max:255',
             'industrie' => 'nullable|string|max:255',
             'type_company' => 'nullable|string|max:255',
             'location' => 'nullable|string|max:255',
         ]);

         // Get the User
         $user = User::find($userId);
         if (!$user) return response()->json(['error' => 'User not found'], 404);

         // Get Recruiter
         $recruiter = Recruiter::where('user_id', $userId)->first();
         if (!$recruiter) return response()->json(['error' => 'Recruiter not found'], 404);

         // Get Company
         $company = Companies::find($recruiter->company_id);
         if (!$company) return response()->json(['error' => 'Company not found'], 404);

         // Update user name
         if (!empty($validated['name'])) {
             $user->name = $validated['name'];
             $user->save();
         }

         // Update company name
         if (!empty($validated['company_name'])) {
             $company->company_name = $validated['company_name'];
             $company->save();
         }

         // Update recruiter table
         if (!empty($validated['industrie'])) {
             $recruiter->industrie = $validated['industrie'];
         }

         if (!empty($validated['type_company'])) {
             $recruiter->type_company = $validated['type_company'];
         }

         if (!empty($validated['location'])) {
             $recruiter->location = $validated['location'];
         }

         $recruiter->save();

         return response()->json([
             'success' => true,
             'message' => 'General information updated successfully',
             'data' => [
                 'user' => $user,
                 'company' => $company,
                 'recruiter' => $recruiter,
             ]
         ]);

     } catch (\Exception $e) {
         Log::error('Error in updateGeneralInfo: ' . $e->getMessage());
         return response()->json([
             'error' => 'Server error',
             'message' => $e->getMessage()
         ], 500);
     }
 }




 public function updateCompanyLogo(Request $request)
 {
     try {
         $userId = Auth::id();
         if (!$userId) {
             Log::info("Unauthorized access to updateCompanyLogo");
             return response()->json(['error' => 'Unauthorized'], 401);
         }

         // Validate file
         $request->validate([
             'logo' => 'required|image|mimes:jpeg,png,jpg|max:4096',
         ]);

         // Get recruiter
         $recruiter = Recruiter::where('user_id', $userId)->first();
         if (!$recruiter) {
             Log::info("Recruiter not found for user_id: {$userId}");
             return response()->json(['error' => 'Recruiter not found'], 404);
         }

         // Get company
         $company = Companies::find($recruiter->company_id);
         if (!$company) {
             Log::info("Company not found for recruiter_id: {$recruiter->id}");
             return response()->json(['error' => 'Company not found'], 404);
         }

         // حذف الصورة القديمة إذا وجدت
         if ($company->logo && \Storage::exists('public/logos/' . $company->logo)) {
             \Storage::delete('public/logos/' . $company->logo);
             Log::info("Old logo deleted: {$company->logo}");
         }

         // رفع الصورة الجديدة
         $file = $request->file('logo');
         $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
         $file->storeAs('public/logos', $fileName);
         Log::info("Logo stored: {$fileName}");

         // Update company logo (column name = logo)
         $company->logo = $fileName;
         $company->save();
         Log::info("Company logo updated in DB: {$fileName}");

         return response()->json([
             'message' => 'Company logo updated successfully',
             'logo' => "{$company->logo}", // returns logos/FILENAME.jpg
         ]);

     } catch (\Exception $e) {
         Log::error("Error in updateCompanyLogo: " . $e->getMessage());
         return response()->json([
             'error' => $e->getMessage(),
         ], 500);
     }
 }


 public function updateCompanyDescription(Request $request)
 {
     try {
         // Get the authenticated user's ID
         $userId = Auth::id();
         if (!$userId) {
             Log::info("Unauthorized access to updateCompanyDescription");
             return response()->json(['error' => 'Unauthorized'], 401);
         }

         // Validate the request input
         $request->validate([
             'description' => 'required|string|max:2000', // Description is required, max 2000 chars
         ]);

         // Get the recruiter linked to the authenticated user
         $recruiter = Recruiter::where('user_id', $userId)->first();
         if (!$recruiter) {
             Log::info("Recruiter not found for user_id: {$userId}");
             return response()->json(['error' => 'Recruiter not found'], 404);
         }

         // Get the company linked to the recruiter
         $company = Companies::find($recruiter->company_id);
         if (!$company) {
             Log::info("Company not found for recruiter_id: {$recruiter->id}");
             return response()->json(['error' => 'Company not found'], 404);
         }

         // Update the company's description
         $company->description = $request->input('description');
         $company->save();

         Log::info("Company description updated for company_id: {$company->id}");

         // Return success response with the new description
         return response()->json([
             'message' => 'Company description updated successfully',
             'description' => $company->description,
         ], 200);

     } catch (\Exception $e) {
         // Log any unexpected errors
         Log::error("Error in updateCompanyDescription: " . $e->getMessage());
         return response()->json([
             'error' => $e->getMessage(),
         ], 500);
     }
 }



}
