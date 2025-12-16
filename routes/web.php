<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AudioController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\FAQController;
use App\Http\Controllers\Admin\AnswerController;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Controllers\Admin\GeneralPlaylistController;


Route::get('/', function () {
    return view('auth.start');
});

Route::prefix('admin')->name('admin.')->group(function () {


    Route::get('login', [AuthController::class, 'showLoginForm'])->name('showLoginForm');
    Route::post('login', [AuthController::class, 'login'])->name('login');



    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
        Route::get('/profile/edit', [AuthController::class, 'edit'])->name('profile.edit');
        Route::post('/profile/update', [AuthController::class, 'update'])->name('profile.update');
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');




        Route::middleware(['auth:admin',  SuperAdminMiddleware::class])->group(function () {

            Route::get('admins', [AdminController::class, 'index'])->name('admins.index');
            Route::get('admins/create', [AdminController::class, 'create'])->name('admins.create');
            Route::post('admins', [AdminController::class, 'store'])->name('admins.store');
            Route::get('admins/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
            Route::put('admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
            Route::delete('admins/{admin}', [AdminController::class, 'destroy'])->name('admins.destroy');
        });

        Route::resource('users', UserController::class);

        Route::resource('categories', CategoryController::class);
        Route::resource('audios', AudioController::class);
        Route::get('useraudio', [AudioController::class, 'usersAudioes'])->name('usersAudioes');



        Route::resource('questions', App\Http\Controllers\Admin\QuestionController::class);
        Route::resource('answers', App\Http\Controllers\Admin\AnswerController::class);

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');



        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');

        Route::resource('faqs', FAQController::class);


        Route::delete('answers/{answer}', [AnswerController::class, 'destroy'])->name('answers.destroy');




        Route::resource('general-playlists', GeneralPlaylistController::class);
        Route::get('general-playlists/{id}', [GeneralPlaylistController::class, 'show'])->name('general-playlists.show');

    });
});
