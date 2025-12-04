<?php

use Illuminate\Support\Facades\Route;

// Reporter Controllers
use App\Http\Controllers\ReporterController;
use App\Http\Controllers\ReporterDashboardController;
use App\Http\Controllers\ReporterChatController;
use App\Http\Controllers\ReporterNotificationController;
use App\Http\Controllers\ReporterSettingsController;

// Auth Controllers
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;

// Officer Controllers
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\OfficerChatController;
use App\Http\Controllers\OfficerNotificationController;

// Admin Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminNotificationController;
use App\Http\Controllers\AdminSettingController;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'campussafeline')->name('home');
Route::view('/faqs', 'reporter.faqs')->name('faqs');
Route::view('/about', 'about')->name('about');



/*
|--------------------------------------------------------------------------
| Guest (Not Logged In)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Register/Login
    Route::get('register', [\App\Http\Controllers\Auth\RegisterController::class, 'create'])->name('register');
    Route::post('register', [\App\Http\Controllers\Auth\RegisterController::class, 'store']);

    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    // Google Login
    Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
});



/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');



/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::redirect('/dashboard', '/reporter/dashboard');


    /*
    |--------------------------------------------------------------------------
    | Reporter Routes
    |--------------------------------------------------------------------------
    */
Route::prefix('reporter')->name('reporter.')->group(function () {

    Route::get('/dashboard', [ReporterDashboardController::class, 'index'])->name('dashboard');

    // Report creation
    Route::get('/create', [ReporterController::class, 'create'])->name('create');
    Route::post('/store', [ReporterController::class, 'store'])->name('store');
    Route::view('/track', 'reporter.track-case')->name('track');
    Route::get('/track', [ReporterController::class, 'trackForm'])->name('track');
Route::get('/track/show', [ReporterController::class, 'trackShow'])->name('trackShow');

    // Case viewing
    Route::get('/case/{id}', [ReporterController::class, 'view'])->name('view');
    

    // Notifications
    Route::get('/notifications', [ReporterNotificationController::class, 'index'])
        ->name('notifications');

    Route::post('/notifications/mark-all-as-read', [ReporterNotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllAsRead');

    Route::post('/notifications/{user_notification}/read', [ReporterNotificationController::class, 'markAsRead'])
        ->name('notifications.markAsRead');

    Route::delete('/notifications/{user_notification}', [ReporterNotificationController::class, 'destroy'])
        ->name('notifications.destroy');
        
  
    Route::get('/chat/{case}', [ReporterChatController::class, 'index'])->name('chat');
    Route::post('/chat/{case}', [ReporterChatController::class, 'store'])->name('chat.send');
       Route::get('chat/select', [ReporterChatController::class, 'selectCase'])->name('chat.selectCase');



    Route::get('/settings', [ReporterSettingsController::class, 'index'])->name('settings');
    
    // Update profile photo
    Route::patch('/settings/photo', [ReporterSettingsController::class, 'updatePhoto'])
        ->name('settings.update-photo');
// Update profile info (name, email, student_id)
Route::patch('/settings/profile', [ReporterSettingsController::class, 'updateProfile'])
    ->name('settings.update-profile');

    // Update password
    Route::patch('/settings/password', [ReporterSettingsController::class, 'updatePassword'])
        ->name('settings.update-password');

});

    /*
    |--------------------------------------------------------------------------
    | Officer Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('officer')->name('officer.')->group(function () {

        Route::get('/dashboard', [OfficerController::class, 'dashboard'])->name('dashboard');

    Route::get('/cases', [OfficerController::class, 'cases'])->name('cases');
Route::get('/cases/{case}', [OfficerController::class, 'showCase'])->name('cases.showCase');
Route::get('/cases/{case}/resolve', [OfficerController::class, 'resolve'])->name('cases.resolve');
Route::post('/cases/{case}/resolve', [OfficerController::class, 'resolveSubmit'])->name('cases.resolve.submit');


Route::post('/cases/{case}/update-status', [OfficerController::class, 'updateCaseStatus'])->name('cases.update-status');

        Route::get('/notifications', [OfficerNotificationController::class, 'index'])->name('notifications');

        // Chat
        Route::get('/messages', [OfficerChatController::class, 'index'])->name('messages');
        Route::get('/messages/{case}', [OfficerChatController::class, 'show'])->name('messages.show');
        Route::post('/messages/{case}', [OfficerChatController::class, 'store'])->name('messages.store');
    });



    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users
    Route::get('/users', [AdminUserController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Notifications
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications');
    Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('admin.notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'markAllAsRead'])->name('admin.notifications.readAll');
    Route::delete('/notifications/{id}', [AdminNotificationController::class, 'destroy'])->name('admin.notifications.delete');

    // Settings
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::post('/reports/{report}/assign', [AdminController::class, 'assignOfficer'])
        ->name('admin.reports.assign');
});



/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return view('errors.404');
});
