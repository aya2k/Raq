<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\AudioController;
use App\Http\Controllers\User\QuizController;
use App\Http\Controllers\User\FAQController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\User\PlaylistController;
use App\Http\Controllers\User\GeneralPlaylistController;





Route::prefix('v1/user')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware(['auth:user_api'])->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('profile/update', [AuthController::class, 'update']);
        Route::post('profile/updatePassword', [AuthController::class, 'updatePassword']);

        Route::post('logout', [AuthController::class, 'logout']);

        Route::get('categories', [CategoryController::class, 'index']);
        Route::get('categories/{category}', [CategoryController::class, 'show']);
        Route::get('MainCategory', [CategoryController::class, 'MainCategory']);
        Route::get('subcategories', [CategoryController::class, 'subcategories']);


        Route::get('categories/{category}/audios', [AudioController::class, 'index']);

        Route::get('/quiz/questions', [QuizController::class, 'getQuestions']);
        Route::post('/quiz/submit', [QuizController::class, 'submitAnswers']);

        Route::post('/audios', [App\Http\Controllers\User\AudioController::class, 'store']);
        Route::get('/audios', [AudioController::class, 'myaudios']);

        Route::Post('/audios/{id}/play', [AudioController::class, 'playAudio']);

        Route::post('/audios/{audio}/favorite', [AudioController::class, 'toggleFavorite']);
        Route::get('/favorites', [AudioController::class, 'favorites']);
        Route::delete('/audios/{id}', [AudioController::class, 'destroy']);


        Route::get('faqs', [FAQController::class, 'index']);

        Route::get('/settings', [SettingController::class, 'contact']);

        Route::apiResource('playlists', PlaylistController::class);

        Route::post('/{id}/add-sound', [PlaylistController::class, 'addSound']);
        Route::delete('/{id}/remove-sound', [PlaylistController::class, 'removeSound']);




        Route::get('general-playlists', [GeneralPlaylistController::class, 'index']);
        Route::get('general-playlists/{id}', [GeneralPlaylistController::class, 'show']);
    });
});
