<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Front\AppointmentController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\ProductServiceController;
use App\Http\Controllers\ProductServiceCategoryController;
use Illuminate\Support\Facades\Route;
use App\Models\Service;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',[FrontController::class, 'index'])->name('front.index');
Route::get('/about',[FrontController::class, 'about'])->name('front.about');
Route::get('/contact',[FrontController::class, 'contact'])->name('front.contact');
Route::get('/blogs',[FrontController::class, 'blogs'])->name('front.blogs');
Route::get('/blog/{slug}',[FrontController::class, 'blogDetail'])->name('front.blog.detail');
Route::get('/appointment',[FrontController::class, 'appointment'])->name('front.appointment');
Route::get('/monthly-special',[FrontController::class, 'monthlySpecial'])->name('front.monthly-special');
Route::get('/promotion',[FrontController::class, 'promotion'])->name('front.promotion');
Route::get('/resources',[FrontController::class, 'resources'])->name('front.resources');
Route::get('/reviews',[FrontController::class, 'reviews'])->name('front.reviews');
Route::get('/rewards',[FrontController::class, 'rewards'])->name('front.rewards');
Route::get('/shop',[FrontController::class, 'shop'])->name('front.shop');
Route::get('/special-treatment',[FrontController::class, 'specialTreatment'])->name('front.special-treatment');
Route::get('/treatment-service',[FrontController::class, 'treatmentService'])->name('front.treatment-service');
Route::get('/wellness-service',[FrontController::class, 'wellnessService'])->name('front.wellness-service');
Route::get('/bellus-facials',[FrontController::class, 'bellusFacials'])->name('front.bellus-facials');
Route::get('/our/services',[FrontController::class, 'ourServices'])->name('front.our/services');
Route::get('/service/detail',[FrontController::class, 'detail'])->name('front.service.detail.view');
Route::get('/services-details/{id}', [FrontController::class, 'showServiceChilds'])->name('front.services.show');


Route::post('appointment/set',[AppointmentController::class, 'appointmentSet'])->name('front.appointment-set');
Route::get('/fetch-provider-availability/{providerId}', [AppointmentController::class, 'fetchProviderAvailability'])->name('fetch.provider.availability');

Route::get('/service/{id}', [ProductServiceController::class, 'show'])->name('service.show');

Route::get('/service-detail/{id}/{treatmentId?}', [ProductServiceController::class, 'showService'])
    ->name('front.service.detail');

Route::get('/services/{id}/has-treatments', function ($id) {
    // Get the service from the database by ID
    $service = Service::find($id);

    // Check if service exists
    if ($service) {
        // Get the service_id and treatment_id from session
        $sessionServiceId = session('service_id');
        $sessionTreatmentIds = session('treatment_id', []);

        // Check if the session has a treatment_id and if the service_id matches
        $hasTreatmentInSession = in_array($id, $sessionTreatmentIds) && $sessionServiceId == $id;

        // Check if the service has treatments in the database and return JSON
        return response()->json([
            'hasTreatments' => $service->treatments()->exists(),
            'hasTreatmentInSession' => $hasTreatmentInSession,
        ]);
    }

    // If service not found, return false
    return response()->json(['hasTreatments' => false, 'hasTreatmentInSession' => false]);
});

// Route::get('/service-detail/{id}', [ProductServiceController::class, 'showService'])->name('front.service-detail');
Route::post('/services-appointment', [ProductServiceController::class, 'store'])->name('appointment.store');

    Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
    Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::prefix('/admin')->middleware(['super-admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::put('/home-pages/{cmsPage}', [CmsPageController::class, 'updateHome'])->name('home-pages.update');
    Route::get('/cms/home/edit', [CmsPageController::class, 'editHome'])->name('cms.home.edit');

    Route::put('/about-pages/{cmsPage}', [CmsPageController::class, 'updateAbout'])->name('about-pages.update');
    Route::get('/cms/about/edit', [CmsPageController::class, 'editAbout'])->name('cms.about.edit');

    Route::get('/cms/website-settings/edit', [CmsPageController::class, 'editWebsiteSettings'])->name('cms.website-settings.edit');
    Route::put('/website-settings/{cmsPage}', [CmsPageController::class, 'updateWebsiteSettings'])->name('website-settings.update');

    Route::put('/contact-pages/{cmsPage}', [CmsPageController::class, 'updateContact'])->name('contact-pages.update');
    Route::get('/cms/contact/edit', [CmsPageController::class, 'editContact'])->name('cms.contact.edit');

    Route::get('team-members', [TeamMemberController::class, 'index'])->name('team-members.index');
    Route::get('team-members/create', [TeamMemberController::class, 'create'])->name('team-members.create');
    Route::post('team-members', [TeamMemberController::class, 'store'])->name('team-members.store');
    Route::get('team-members/{teamMember}/edit', [TeamMemberController::class, 'edit'])->name('team-members.edit');
    Route::put('team-members/{teamMember}', [TeamMemberController::class, 'update'])->name('team-members.update');
    Route::delete('team-members/{teamMember}', [TeamMemberController::class, 'destroy'])->name('team-members.destroy');

    Route::prefix('profile')->name('admin.profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
    });

    Route::get('services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    Route::get('productservice/{id}/detail', [App\Http\Controllers\Admin\ProductServiceController::class, 'warehouseDetail'])->name('productservice.detail')->middleware(['auth']);
    Route::post('empty-cart', [App\Http\Controllers\Admin\ProductServiceController::class, 'emptyCart'])->middleware(['auth']);
    Route::post('warehouse-empty-cart', [App\Http\Controllers\Admin\ProductServiceController::class, 'warehouseemptyCart'])->name('warehouse-empty-cart')->middleware(['auth']);
    Route::resource('productservice', App\Http\Controllers\Admin\ProductServiceController::class)->middleware(['auth']);

    Route::get('products', [App\Http\Controllers\Admin\ProductServiceController::class, 'productIndex'])->name('productservice.productIndex')->middleware(['auth']);

    Route::resource('blogs', AdminBlogController::class);

    Route::resource('product-category', ProductServiceCategoryController::class);

});
