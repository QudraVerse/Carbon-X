<?php
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SENIOP\Auth\RegisterController;
use App\Http\Controllers\SENIOP\Auth\SENIOPForgotPasswordController;
use App\Http\Controllers\SENIOP\CandidatController;
use App\Http\Controllers\SENIOP\ExperiencecandidatesController;
use App\Http\Controllers\SENIOP\RecruiterController;
use App\Http\Controllers\SENIOP\AddskillsController;
use App\Http\Controllers\SENIOP\PreferencesController;
use App\Http\Controllers\SENIOP\CompaniesController;
use App\Http\Controllers\SENIOP\ChatController;
use App\Http\Controllers\SENIOP\MissionController;
use App\Http\Controllers\SENIOP\GenralskillsController;
use App\Http\Controllers\SENIOP\Auth\LoginController;
use App\Http\Controllers\SENIOP\LikesController;
use App\Http\Controllers\SENIOP\MatchsController;
use App\Http\Controllers\SENIOP\CitysController;
use App\Http\Controllers\SENIOP\IndustryController;
use App\Http\Controllers\SENIOP\TagsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
 Laravel's API routes (api.php). However, API routes in Laravel are typically used for
 returning structured data (such as JSON) rather than rendering HTML views.

If you want to display the products in an HTML view, you should use web routes
(web.php) instead of API routes. Here's how you can modify your code
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/SENIOP/register', [RegisterController::class, 'register']);
Route::post('/SENIOP/login', [LoginController::class, 'doLogin']);
Route::post('/SENIOP/loginWithLastUser', [LoginController::class, 'loginWithLastUser']);
Route::post('/SENIOP/candidat', [CandidatController::class, 'store']);
Route::post('/SENIOP/recruiter', [RecruiterController::class, 'store']);
Route::post('/SENIOP/forgetpassword', [SENIOPForgotPasswordController::class, 'forgetpassword']);
Route::post('/SENIOP/validationemail', [SENIOPForgotPasswordController::class, 'validationemail']);
Route::post('/SENIOP/validatecode', [SENIOPForgotPasswordController::class, 'validatecode']);
Route::get('/SENIOP/getUserCredentials/{user_id}', [CandidatController::class, 'getUserCredentials']);


Route::middleware('auth:sanctum')->post('/SENIOP/registernumber', [RegisterController::class, 'registernumber']);
Route::middleware('auth:sanctum')->post('/SENIOP/introduction', [CandidatController::class, 'introduction']);
Route::middleware('auth:sanctum')->post('/SENIOP/updateDescription', [CandidatController::class, 'updateDescription']);
Route::middleware('auth:sanctum')->post('/SENIOP/updateExperience', [CandidatController::class, 'updateExperience']);
Route::middleware('auth:sanctum')->post('/SENIOP/updateProfilePhoto', [CandidatController::class, 'updateProfilePhoto']);
Route::middleware('auth:sanctum')->post('/SENIOP/AddExperience', [ExperiencecandidatesController::class, 'AddExperience']);
Route::middleware('auth:sanctum')->put('/SENIOP/EditExperience/{experienceId}', [ExperiencecandidatesController::class, 'EditExperience']);
Route::middleware('auth:sanctum')->put('/SENIOP/updateCandidateInfo/{user_id}', [CandidatController::class, 'updateCandidateInfo']);
Route::middleware('auth:sanctum')->delete('/SENIOP/deleteExperience/{experienceId}', [ExperiencecandidatesController::class, 'deleteExperience']);
Route::middleware('auth:sanctum')->get('/SENIOP/candidateshow', [CandidatController::class, 'show']);
Route::middleware('auth:sanctum')->get('/SENIOP/experiencecandidatesshow', [ExperiencecandidatesController::class, 'show']);
Route::middleware('auth:sanctum')->get('/SENIOP/experiencecandidatesshow/{experienceId}', [ExperiencecandidatesController::class, 'showbyid']);
Route::middleware('auth:sanctum')->post('/SENIOP/addskills', [AddskillsController::class, 'addskills']);
Route::middleware('auth:sanctum')->put('/SENIOP/updateskills', [AddskillsController::class, 'updateskills']);
Route::middleware('auth:sanctum')->post('/SENIOP/updatePreferences', [PreferencesController::class, 'updatePreferences']);
Route::middleware('auth:sanctum')->post('/SENIOP/updateUserPreferences/{userId}', [PreferencesController::class, 'updateUserPreferences']);
Route::middleware('auth:sanctum')->post('/SENIOP/AddCandidateCv', [CandidatController::class, 'AddCandidateCv']);
Route::middleware('auth:sanctum')->get('/SENIOP/getCandidateCv', [CandidatController::class, 'getCandidateCv']);
Route::middleware('auth:sanctum')->get('/SENIOP/data', [CandidatController::class, 'getCandidateData']);
Route::middleware('auth:sanctum')->post('/SENIOP/Recruteurintroduction', [CompaniesController::class, 'createRecruteurProfile']);
Route::get('/SENIOP/showCompanies', [CompaniesController::class, 'showCompanies']);
Route::middleware('auth:sanctum')->post('/SENIOP/createGeneral', [RecruiterController::class, 'createGeneral']);
Route::middleware('auth:sanctum')->post('/SENIOP/AddMission', [MissionController::class, 'AddMission']);
Route::middleware('auth:sanctum')->get('/SENIOP/MissionshowID/{missionId}', [MissionController::class, 'showbyid']);
Route::middleware('auth:sanctum')->put('/SENIOP/EditMission/{missionId}', [MissionController::class, 'EditMission']);
Route::middleware('auth:sanctum')->delete('/SENIOP/DeleteMission/{missionId}', [MissionController::class, 'deleteMission']);
Route::middleware('auth:sanctum')->post('/SENIOP/ADDGeneralSkills', [GenralskillsController::class, 'ADDGeneralSkills']);
Route::get('/SENIOP/showGenralskills', [GenralskillsController::class, 'showGenralskills']);
Route::middleware('auth:sanctum')->get('/SENIOP/Missionshow', [MissionController::class, 'Missionshow']);
Route::middleware('auth:sanctum')->post('/SENIOP/addSkillsmission', [AddskillsController::class, 'addSkillsmission']);
Route::middleware('auth:sanctum')->post('/SENIOP/addRecruiterPreferences', [PreferencesController::class, 'addRecruiterPreferences']);
Route::middleware('auth:sanctum')->post('/SENIOP/updateRecruiterPreferences', [PreferencesController::class, 'updateRecruiterPreferences']);
Route::middleware('auth:sanctum')->get('/SENIOP/getRecruiterData', [RecruiterController::class, 'getRecruiterData']);
Route::middleware('auth:sanctum')->post('/SENIOP/addSkillspermission', [AddskillsController::class, 'addSkillspermission']);
Route::middleware('auth:sanctum')->get('/SENIOP/getRecruiterPLAN', [RecruiterController::class, 'getRecruiterPLAN']);
Route::middleware('auth:sanctum')->get('/SENIOP/getCandidatPLAN', [CandidatController::class, 'getCandidatPLAN']);
Route::middleware('auth:sanctum')->post('/SENIOP/Rupdateswipnumber', [RecruiterController::class, 'Rupdateswipnumber']);
Route::middleware('auth:sanctum')->post('/SENIOP/Cupdateswipnumber', [CandidatController::class, 'Cupdateswipnumber']);
Route::middleware('auth:sanctum')->put('/SENIOP/candidat/updateToPremium/{userId}', [CandidatController::class, 'updateToPremium']);
Route::middleware('auth:sanctum')->put('/SENIOP/recruiter/updatePlan/{userId}/{plan}', [RecruiterController::class, 'updatePlan']);
Route::middleware('auth:sanctum')->post('/SENIOP/recruiter/updateGeneralInfo', [RecruiterController::class, 'updateGeneralInfo']);
Route::middleware('auth:sanctum')->post('/SENIOP/recruiter/updateCompanyLogo', [RecruiterController::class, 'updateCompanyLogo']);
Route::middleware('auth:sanctum')->post('/SENIOP/recruiter/updateCompanyDescription', [RecruiterController::class, 'updateCompanyDescription']);


/*MAtching*/

Route::middleware('auth:sanctum')->get('/SENIOP/jobs', [MissionController::class, 'jobs']);
Route::middleware('auth:sanctum')->post('/SENIOP/likeMission', [LikesController::class, 'likeMission']);
Route::middleware('auth:sanctum')->post('/SENIOP/likeMissioncandidate', [LikesController::class, 'likeMissioncandidate']);
Route::middleware('auth:sanctum')->get('/SENIOP/matches/candidate/{candidate_id}', [MatchsController::class, 'getMatchesForCandidate']);
Route::middleware('auth:sanctum')->get('/SENIOP/matches/mission/{mission_id}', [MatchsController::class, 'getMatchesForMission']);
Route::middleware('auth:sanctum')->get('/SENIOP/CandidatesData/{missionId}', [CandidatController::class, 'CandidatesData']);
Route::middleware('auth:sanctum')->get('/SENIOP/Candidatesforu/{missionId}', [CandidatController::class, 'Candidatesforu']);
Route::middleware('auth:sanctum')->get('/SENIOP/getCandidatesByMission/{missionId}', [ChatController::class, 'getCandidatesByMission']);
Route::middleware('auth:sanctum')->get('/SENIOP/getMessagesByThread/{threadId}', [ChatController::class, 'getMessagesByThread']);
Route::middleware('auth:sanctum')->post('/SENIOP/sendMessage', [ChatController::class, 'sendMessage']);
Route::middleware('auth:sanctum')->get('/SENIOP/missionforyou', [CandidatController::class, 'missionforyou']);
Route::middleware('auth:sanctum')->get('/SENIOP/ProfilCondi', [CandidatController::class, 'ProfilCondi']);
Route::middleware('auth:sanctum')->get('/SENIOP/matches/getMissionsByCandidate',[ChatController::class, 'getMissionsByCandidate']);
Route::middleware('auth:sanctum')->delete('/SENIOP/deleteAccount', [RegisterController::class, 'deleteAccount']);
Route::get('/SENIOP/showCitys', [CitysController::class, 'showCitys']);
Route::get('/SENIOP/showIndustry', [IndustryController::class, 'showIndustry']);
Route::get('/SENIOP/showTags', [TagsController::class, 'showTags']);

