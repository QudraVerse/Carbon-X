<?php

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\MatchsController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\CitysController;
use App\Http\Controllers\GenralskillsController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\BrandsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShortcodeController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProductCategoriesController;
use App\Http\Controllers\OdooIntegrationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectsCategoriesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\BlogsCategoryController;
use App\Http\Controllers\careerController;
use App\Http\Controllers\careerCategoryController;
use App\Http\Controllers\JobofferController;
use App\Http\Controllers\JobapplicationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\ErrorpageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. Thesesi
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/************************
 * odoo
 ************************/
Route::get('/products-categories-list', [ProductCategoriesController::class, 'showall'])->name('products-categories.showall');
Route::get('/projects-categories-list', [ProjectsCategoriesController::class, 'showall'])->name('projects-categories.showall');
Route::get('/products_list', [OdooIntegrationController::class, 'showProducts']);

/************************
 * AUTH ROUTING
 ************************/

Route::get('/register', [RegisterController::class, 'create']);
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/logout', [LogoutController::class, 'destroy'])
    ->middleware('auth');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'doLogin']);

Route::post('/logout', [LogoutController::class, 'doLogout']);





/************************
 * PUBLIC ROUTES
 ************************/
//Route::get('/', function () {
//    return view('auth.login');
//});
Route::redirect('/', '/accueil');


// Route::get('/home', function () {
//     return view('welcome');
// });

// Route::get('/product-details', function () {
//     return view('frontend.pages.product_details');
// });



/************************
    * ADMIN ROUTES
************************/
Route::namespace('Admin')->middleware(['auth', 'superuser'])->group(function () {

    /************************
        * Errorpage ROUTES
    ************************/
    Route::get('/admin/underupdates', [ErrorpageController::class, 'underupdates'])->name('Errorpage.underupdates');
    

    /************************
     *  * contact ROUTES
    ************************/
    Route::get('/admin/contact', [ContactController::class, 'index'])->name('contact.index');

     /************************
     ** subscription ROUTES
    ************************/
    Route::get('/admin/subscription', [SubscriptionController::class, 'show'])->name('subscription.show');
    Route::get('/admin/subscription/export', [SubscriptionController::class, 'export'])->name('subscription.export');
    Route::put('/admin/subscription/{id}', [SubscriptionController::class, 'update'])->name('subscription.update');

    /************************
        * candidates ROUTES
    ************************/
    Route::get('/admin/candidates', [CandidatController::class, 'index'])->name('candidates.index');
    Route::get('/admin/candidates/create', [CandidatController::class, 'create'])->name('candidates.create');
    Route::post('/admin/candidates', [CandidatController::class, 'store'])->name('candidates.store');
    Route::get('/admin/candidates/{id}/edit', [CandidatController::class, 'edit'])->name('candidates.edit');
    Route::put('/admin/candidates/{id}', [CandidatController::class, 'update'])->name('candidates.update');
    Route::delete('/admin/candidates/{id}', [CandidatController::class, 'destroy'])->name('candidates.destroy');
    Route::get('/admin/candidates/export', [CandidatController::class, 'export'])->name('candidates.export');

    /************************
        * recruiters ROUTES
    ************************/
    Route::get('/admin/recruiters', [RecruiterController::class, 'index'])->name('recruiters.index');
    Route::get('/admin/recruiters/create', [RecruiterController::class, 'create'])->name('recruiters.create');
    Route::post('/admin/recruiters', [RecruiterController::class, 'store'])->name('recruiters.store');
    Route::get('/admin/recruiters/{id}/edit', [RecruiterController::class, 'edit'])->name('recruiters.edit');
    Route::put('/admin/recruiters/{id}', [RecruiterController::class, 'update'])->name('recruiters.update');
    Route::delete('/admin/recruiters/{id}', [RecruiterController::class, 'destroy'])->name('recruiters.destroy');
    Route::get('/admin/recruiters/export', [RecruiterController::class, 'export'])->name('recruiters.export');
        /************************
        * missions ROUTES
    ************************/
    Route::get('/admin/missions', [MissionController::class, 'index'])->name('missions.index');
    Route::get('/admin/missions/create', [MissionController::class, 'create'])->name('missions.create');
    Route::post('/admin/missions', [MissionController::class, 'store'])->name('missions.store');
    Route::get('/admin/missions/{id}/edit', [MissionController::class, 'edit'])->name('missions.edit');
    Route::put('/admin/missions/{id}', [MissionController::class, 'update'])->name('missions.update');
    Route::delete('/admin/missions/{id}', [MissionController::class, 'destroy'])->name('missions.destroy');
    Route::get('/admin/missions/export', [MissionController::class, 'export'])->name('missions.export');

   /************************
        * users ROUTES
    ************************/
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/admin/users/export', [UserController::class, 'export'])->name('users.export');
    // userplan in users
    Route::get('/admin/users/userplanindex', [UserController::class, 'userPlanIndex'])->name('userplanindex');
    Route::get('/admin/users/{id}/userplanedit', [UserController::class, 'userPlanEdit'])->name('userplanedit');
    Route::put('/admin/users/{id}/userplanupdate', [UserController::class, 'userPlanUpdate'])->name('userplanupdate');

    /************************
        * likes ROUTES
    ************************/
    Route::get('/admin/likes', [LikesController::class, 'index'])->name('likes.index');
    Route::get('/admin/likes/create', [LikesController::class, 'create'])->name('likes.create');
    Route::post('/admin/likes', [LikesController::class, 'store'])->name('likes.store');
    Route::get('/admin/likes/{id}/edit', [LikesController::class, 'edit'])->name('likes.edit');
    Route::put('/admin/likes/{id}', [LikesController::class, 'update'])->name('likes.update');
    Route::delete('/admin/likes/{id}', [LikesController::class, 'destroy'])->name('likes.destroy');

    /************************
        * matchs ROUTES
    ************************/
    Route::get('/admin/matches', [MatchsController::class, 'index'])->name('matches.index');
    Route::get('/admin/matches/create', [MatchsController::class, 'create'])->name('matches.create');
    Route::post('/admin/matches', [MatchsController::class, 'store'])->name('matches.store');
    Route::get('/admin/matches/{id}/edit', [MatchsController::class, 'edit'])->name('matches.edit');
    Route::put('/admin/matches/{id}', [MatchsController::class, 'update'])->name('matches.update');
    Route::delete('/admin/matches/{id}', [MatchsController::class, 'destroy'])->name('matches.destroy');


       /************************
        * companies ROUTES
    ************************/
    Route::get('/admin/companies', [CompaniesController::class, 'index'])->name('companies.index');
    Route::get('/admin/companies/create', [CompaniesController::class, 'create'])->name('companies.create');
    Route::post('/admin/companies', [CompaniesController::class, 'store'])->name('companies.store');
    Route::get('/admin/companies/{id}/edit', [CompaniesController::class, 'edit'])->name('companies.edit');
    Route::put('/admin/companies/{id}', [CompaniesController::class, 'update'])->name('companies.update');
    Route::delete('/admin/companies/{id}', [CompaniesController::class, 'destroy'])->name('companies.destroy');
    Route::get('/admin/companies/export', [CompaniesController::class, 'export'])->name('companies.export');

       /************************
        * citys ROUTES
    ************************/
    Route::get('/admin/citys', [CitysController::class, 'index'])->name('citys.index');
    Route::get('/admin/citys/create', [CitysController::class, 'create'])->name('citys.create');
    Route::post('/admin/citys', [CitysController::class, 'store'])->name('citys.store');
    Route::get('/admin/citys/{id}/edit', [CitysController::class, 'edit'])->name('citys.edit');
    Route::put('/admin/citys/{id}', [CitysController::class, 'update'])->name('citys.update');
    Route::delete('/admin/citys/{id}', [CitysController::class, 'destroy'])->name('citys.destroy');
    Route::get('/admin/citys/export', [CitysController::class, 'export'])->name('citys.export');
    
       /************************
        * genralskills ROUTES
    ************************/
    Route::get('/admin/genralskills', [GenralskillsController::class, 'index'])->name('genralskills.index');
    Route::get('/admin/genralskills/create', [GenralskillsController::class, 'create'])->name('genralskills.create');
    Route::post('/admin/genralskills', [GenralskillsController::class, 'store'])->name('genralskills.store');
    Route::get('/admin/genralskills/{id}/edit', [GenralskillsController::class, 'edit'])->name('genralskills.edit');
    Route::put('/admin/genralskills/{id}', [GenralskillsController::class, 'update'])->name('genralskills.update');
    Route::delete('/admin/genralskills/{id}', [GenralskillsController::class, 'destroy'])->name('genralskills.destroy');
    Route::get('/admin/genralskills/export', [GenralskillsController::class, 'export'])->name('genralskills.export');
 
           /************************
        * industry ROUTES
    ************************/

    Route::get('/admin/industry', [IndustryController::class, 'index'])->name('industry.index');
    Route::get('/admin/industry/create', [IndustryController::class, 'create'])->name('industry.create');
    Route::post('/admin/industry', [IndustryController::class, 'store'])->name('industry.store');
    Route::get('/admin/industry/{id}/edit', [IndustryController::class, 'edit'])->name('industry.edit');
    Route::put('/admin/industry/{id}', [IndustryController::class, 'update'])->name('industry.update');
    Route::delete('/admin/industry/{id}', [IndustryController::class, 'destroy'])->name('industry.destroy');
    Route::get('/admin/industry/export', [IndustryController::class, 'export'])->name('industry.export');  
    
        /************************
        * tags ROUTES
    ************************/
    Route::get('/admin/tags', [TagsController::class, 'index'])->name('tags.index');
    Route::get('/admin/tags/create', [TagsController::class, 'create'])->name('tags.create');
    Route::post('/admin/tags', [TagsController::class, 'store'])->name('tags.store');
    Route::get('/admin/tags/{id}/edit', [TagsController::class, 'edit'])->name('tags.edit');
    Route::put('/admin/tags/{id}', [TagsController::class, 'update'])->name('tags.update');
    Route::delete('/admin/tags/{id}', [TagsController::class, 'destroy'])->name('tags.destroy');
    Route::get('/admin/tags/export', [TagsController::class, 'export'])->name('tags.export');  
     
    /************************
     * ChatThread ROUTES
    ************************/
    Route::get('/admin/ChatThread', [ChatController::class, 'index'])->name('chatthreads.index');
    Route::get('/admin/ChatThread/{id}', [ChatController::class, 'show'])->name('chatthreads.show');


    //Route::get('/admin-home', function () { return view('welcome');} );
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::redirect('/admin', '/admin/home');
    
     /************************
        * PRODUCTS ROUTES
    ************************/
    Route::get('/admin/home', [HomeController::class, 'index'])->name('home.index');

    /************************
        * PRODUCTS ROUTES
    ************************/
    Route::get('/admin/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/admin/product', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/admin/product', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/admin/product/{id}/edit', [ProductsController::class, 'edit'])->name('product.edit');
    Route::put('/admin/product/{id}', [ProductsController::class, 'update'])->name('product.update');
    Route::delete('/admin/product/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');

    /************************
     * PRODUCT CATEGORIES ROUTES
     ************************/
    Route::get('/admin/product-categories', [ProductCategoriesController::class, 'index'])->name('product-categories.index');
    Route::get('/admin/product-categories/create', [ProductCategoriesController::class, 'create'])->name('product-categories.create');
    Route::post('/admin/product-categories/store', [ProductCategoriesController::class, 'store'])->name('product-categories.store');
    Route::get('/admin/product-categories/{id}/edit', [ProductCategoriesController::class, 'edit'])->name('product-categories.edit');
    Route::put('/admin/product-categories/{id}', [ProductCategoriesController::class, 'update'])->name('product-categories.update');
    Route::delete('/admin/product-categories/{id}', [ProductCategoriesController::class, 'destroy'])->name('product-categories.destroy');




    /************************
     * services ROUTES 
     ************************/
    Route::get('/admin/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/admin/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/admin/services/store', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/admin/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/admin/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
    /************************
     * Services CATEGORIES ROUTES
     ************************/
    Route::get('/admin/service-categories', [ServiceCategoryController::class, 'index'])->name('service-categories.index');
    Route::get('/admin/service-categories/create', [ServiceCategoryController::class, 'create'])->name('service-categories.create');
    Route::post('/admin/service-categories/store', [ServiceCategoryController::class, 'store'])->name('service-categories.store');
    Route::get('/admin/service-categories/{id}/edit', [ServiceCategoryController::class, 'edit'])->name('service-categories.edit');
    Route::put('/admin/service-categories/{id}', [ServiceCategoryController::class, 'update'])->name('service-categories.update');
    Route::delete('/admin/service-categories/{id}', [ServiceCategoryController::class, 'destroy'])->name('service-categories.destroy');



        /************************
        * Pages ROUTES
        ************************/

    Route::resource('pages', PageController::class);
    Route::get('/admin/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/admin/pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::post('/admin/pages', [PageController::class, 'store'])->name('pages.store');
    Route::get('/admin/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/admin/admin/pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::delete('/admin/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

        /************************
        * media ROUTES
        ************************/


    Route::get('/admin/media', [ImageController::class, 'index'])->name('media.index');
    Route::get('/admin/media/upload', [ImageController::class, 'showUploadForm'])->name('media.uploadForm');
    Route::post('/admin/media/upload', [ImageController::class, 'upload'])->name('media.upload');


 /************************
     * brands ROUTES
     ************************/

     Route::get('/admin/brands', [BrandsController::class, 'index'])->name('brands.index');
     Route::get('/admin/brands/create', [BrandsController::class, 'create'])->name('brands.create');
     Route::post('/admin/brands/store', [BrandsController::class, 'store'])->name('brands.store');
     Route::get('/admin/brands/{id}/edit', [BrandsController::class, 'edit'])->name('brands.edit');
     Route::put('/admin/brands/{id}', [BrandsController::class, 'update'])->name('brands.update');
     Route::delete('/admin/brands/{id}', [BrandsController::class, 'destroy'])->name('brands.destroy');

 /************************
     * testimonials ROUTES
     ************************/

     Route::get('/admin/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
     Route::get('/admin/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
     Route::post('/admin/testimonials/store', [TestimonialController::class, 'store'])->name('testimonials.store');
     Route::get('/admin/testimonials/{id}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
     Route::put('/admin/testimonials/{id}', [TestimonialController::class, 'update'])->name('testimonials.update');
     Route::delete('/admin/testimonials/{id}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

 /************************
     * Projects/Portfolio ROUTES
     ************************/
    Route::get('/admin/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/admin/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/admin/projects/store', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/admin/projects/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/admin/projects/{id}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/admin/projects/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        /************************
     * Projects CATEGORIES ROUTES
     ************************/
    Route::get('/admin/projects-categories', [ProjectsCategoriesController::class, 'index'])->name('projects-categories.index');
    Route::get('/admin/projects-categories/create', [ProjectsCategoriesController::class, 'create'])->name('projects-categories.create');
    Route::post('/admin/projects-categories/store', [ProjectsCategoriesController::class, 'store'])->name('projects-categories.store');
    Route::get('/admin/projects-categories/{id}/edit', [ProjectsCategoriesController::class, 'edit'])->name('projects-categories.edit');
    Route::put('/admin/projects-categories/{id}', [ProjectsCategoriesController::class, 'update'])->name('projects-categories.update');
    Route::delete('/admin/projects-categories/{id}', [ProjectsCategoriesController::class, 'destroy'])->name('projects-categories.destroy');
        /************************
 /************************
     * shortcode_generator ROUTES
     ************************/


     Route::get('/admin/shortcode_generator', function () {
        return view('backend.generator.shortcode_generator');
    })->name('shortcode_generator');  

     Route::get('/admin/shortcode_editor', function () {
        return view('backend.generator.shortcode_editor');
    })->name('shortcode_editor');  
    
    Route::get('/admin/ecommerce/invoices', function () {
        return view('backend.invoices.view');
    })->name('invoice_view');  
    
     
     /************************* Settings ROUTES************************/
                 /************************
             * general_settings ROUTES
             ************************/
            Route::get('/admin/general_settings', [SettingsController::class, 'indexgeneral_settings'])->name('general_settings.index');
            Route::put('/admin/general_settings', [SettingsController::class, 'updateAllgeneral_settings'])->name('general_settings.updateAll');
            Route::delete('/admin/general_settings/{id}', [SettingsController::class, 'destroygeneral_settings'])->name('general_settings.destroy');

            /************************
             * pagesstyle ROUTES
             ************************/

            Route::get('/admin/pagesstyle', [SettingsController::class, 'indexpagesstyle'])->name('pagesstyle.index');
            Route::put('/admin/pagesstyle', [SettingsController::class, 'updateAllPagesStyle'])->name('pagesstyle.updateAll');
            Route::delete('/admin/pagesstyle/{id}', [SettingsController::class, 'destroypagesstyle'])->name('pagesstyle.destroy');
               /************************
             * documnentation ROUTES
             ************************/
            Route::get('/admin/documnentation', [SettingsController::class, 'indexgeneral_documnentation'])->name('documnentation.index');

    /************************
     * blogs ROUTES 
     ************************/
    Route::get('/admin/blogs', [BlogsController::class, 'index'])->name('blogs.index');
    Route::get('/admin/blogs/create', [BlogsController::class, 'create'])->name('blogs.create');
    Route::post('/admin/blogs/store', [BlogsController::class, 'store'])->name('blogs.store');
    Route::get('/admin/blogs/{id}/edit', [BlogsController::class, 'edit'])->name('blogs.edit');
    Route::put('/admin/blogs/{id}', [BlogsController::class, 'update'])->name('blogs.update');
    Route::delete('/admin/blogs/{id}', [BlogsController::class, 'destroy'])->name('blogs.destroy');
    /************************
     * blogs CATEGORIES ROUTES
     ************************/
    Route::get('/admin/blogs-categories', [BlogsCategoryController::class, 'index'])->name('blogs-categories.index');
    Route::get('/admin/blogs-categories/create', [BlogsCategoryController::class, 'create'])->name('blogs-categories.create');
    Route::post('/admin/blogs-categories/store', [BlogsCategoryController::class, 'store'])->name('blogs-categories.store');
    Route::get('/admin/blogs-categories/{id}/edit', [BlogsCategoryController::class, 'edit'])->name('blogs-categories.edit');
    Route::put('/admin/blogs-categories/{id}', [BlogsCategoryController::class, 'update'])->name('blogs-categories.update');
    Route::delete('/admin/blogs-categories/{id}', [BlogsCategoryController::class, 'destroy'])->name('blogs-categories.destroy');

    /************************
     * career ROUTES 
     ************************/
    Route::get('/admin/career', [careerController::class, 'index'])->name('career.index');
    Route::get('/admin/career/create', [careerController::class, 'create'])->name('career.create');
    Route::post('/admin/career/store', [careerController::class, 'store'])->name('career.store');
    Route::get('/admin/career/{id}/edit', [careerController::class, 'edit'])->name('career.edit');
    Route::put('/admin/career/{id}', [careerController::class, 'update'])->name('career.update');
    Route::delete('/admin/career/{id}', [careerController::class, 'destroy'])->name('career.destroy');
    /************************
     * career CATEGORIES ROUTES
     ************************/
    Route::get('/admin/career-categories', [careerCategoryController::class, 'index'])->name('career-categories.index');
    Route::get('/admin/career-categories/create', [careerCategoryController::class, 'create'])->name('career-categories.create');
    Route::post('/admin/career-categories/store', [careerCategoryController::class, 'store'])->name('career-categories.store');
    Route::get('/admin/career-categories/{id}/edit', [careerCategoryController::class, 'edit'])->name('career-categories.edit');
    Route::put('/admin/career-categories/{id}', [careerCategoryController::class, 'update'])->name('career-categories.update');
    Route::delete('/admin/career-categories/{id}', [careerCategoryController::class, 'destroy'])->name('career-categories.destroy');
    /************************
     * jobapplication ROUTES 
     ************************/
    Route::get('/admin/jobapplication', [JobapplicationController::class, 'index'])->name('jobapplication.index');
    Route::get('/admin/jobapplication/create', [JobapplicationController::class, 'create'])->name('jobapplication.create');
    Route::post('/admin/jobapplication/store', [JobapplicationController::class, 'store'])->name('jobapplication.store');
    Route::post('/admin/jobapplication/store', [JobapplicationController::class, 'userstore'])->name('jobapplication.userstore');
    Route::get('/admin/jobapplication/{id}/edit', [JobapplicationController::class, 'edit'])->name('jobapplication.edit');
    Route::put('/admin/jobapplication/{id}', [JobapplicationController::class, 'update'])->name('jobapplication.update');
    Route::delete('/admin/jobapplication/{id}', [JobapplicationController::class, 'destroy'])->name('jobapplication.destroy');
    /************************
     * joboffer ROUTES
     ************************/
    Route::get('/admin/joboffer', [JobofferController::class, 'index'])->name('joboffer.index');
    Route::get('/admin/joboffer/create', [JobofferController::class, 'create'])->name('joboffer.create');
    Route::post('/admin/joboffer/store', [JobofferController::class, 'store'])->name('joboffer.store');
    Route::get('/admin/joboffer/{id}/edit', [JobofferController::class, 'edit'])->name('joboffer.edit');
    Route::put('/admin/joboffer/{id}', [JobofferController::class, 'update'])->name('cjoboffer.update');
    Route::delete('/admin/joboffer/{id}', [JobofferController::class, 'destroy'])->name('joboffer.destroy');
    /************************
     * job-categories ROUTES
     ************************/
    Route::get('/admin/job-categories', [JobCategoryController::class, 'index'])->name('job-categories.index');
    Route::get('/admin/job-categories/create', [JobCategoryController::class, 'create'])->name('job-categories.create');
    Route::post('/admin/job-categories/store', [JobCategoryController::class, 'store'])->name('job-categories.store');
    Route::get('/admin/job-categories/{id}/edit', [JobCategoryController::class, 'edit'])->name('job-categories.edit');
    Route::put('/admin/job-categories/{id}', [JobCategoryController::class, 'update'])->name('job-categories.update');
    Route::delete('/admin/job-categories/{id}', [JobCategoryController::class, 'destroy'])->name('job-categories.destroy');
    /************************
     * payment ROUTES 
     ************************/
    Route::get('/admin/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::get('/admin/payment/create', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/admin/payment/store', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/admin/payment/{id}/edit', [PaymentController::class, 'edit'])->name('payment.edit');
    Route::put('/admin/payment/{id}', [PaymentController::class, 'update'])->name('payment.update');
    Route::delete('/admin/payment/{id}', [PaymentController::class, 'destroy'])->name('payment.destroy');

});



    /************************ ****************************************
        * ************************ publig routing  ************************
    ************************ ****************************************/
    /************************
     * 
        * userstorepayment ROUTES
    ************************/

    Route::post('/userstorepayment', [PaymentController::class, 'userstorepayment'])->name('userstorepayment');

    /************************
     *  * contact ROUTES
    ************************/
    Route::post('/contact', [ContactController::class, 'store'])->name('contactstore');

        /************************
     * * subscription ROUTES
    ************************/
    Route::post('/subscription', [SubscriptionController::class, 'subscription'])->name('subscription');

    /************************
        * Slug ROUTES
    ************************/


    Route::get('/{slug}', 'App\Http\Controllers\SlugController@showBySlug')->name('pages.showBySlug');
    
    /************************
        * products ROUTES
    ************************/

    Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');
        /************************
        * ProductCategories ROUTES
    ************************/

    Route::get('/product-categories/{categories}', [ProductCategoriesController::class, 'show'])->name('product-categories.show');
    
    /************************
        * projects ROUTES
    ************************/

    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
        /************************
        * projects-categories ROUTES
    ************************/

    Route::get('/projects-categories/{projectscategories}', [ProjectsCategoriesController::class, 'show'])->name('projects-categories.show');

        /************************
        * services ROUTES
    ************************/

    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
        /************************
        * service-categories ROUTES
    ************************/
   
    Route::get('/service-categories/{servicescategories}', [ServiceCategoryController::class, 'show'])->name('service-categories.show');

        /************************
        * BLOGS ROUTES
    ************************/

    Route::get('/Blog/{blog}', [BlogsController::class, 'show'])->name('blogs.show');
        /************************
        * BLOGS-categories ROUTES
    ************************/
   
    Route::get('/Blogs-categories/{blogcategories}', [BlogsCategoryController::class, 'show'])->name('blogs-categories.show');
        /************************
            * ShortCode ROUTES
        ************************/

    // Route for handling shortcodes
    Route::get('/{shortcode}', [ShortcodeController::class, 'handleShortcode'])->name('shortcode.handle');
    Route::get('/get-shortcode-config/{shortcodeType}', function ($shortcodeType) {
        // Render the Blade view corresponding to the selected shortcode type
        return view($shortcodeType);


        
});
