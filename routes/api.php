<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/weather', [WeatherController::class, 'fetchWeather']);
    Route::post('/predict', [PredictionController::class, 'predictEfficiency']);
    Route::get('/notifications', [NotificationController::class, 'getNotifications']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::get('/settings', [SettingController::class, 'getSettings']);
    Route::post('/settings', [SettingController::class, 'updateSettings']);
    Route::get('/user/profile', [AuthController::class, 'profile']);                
    Route::post('/user/update', [AuthController::class, 'updateProfile']);          
    Route::post('/user/upload-profile-picture', [AuthController::class, 'uploadProfilePicture']);   
    Route::get('/report/statistics', [ReportController::class, 'getStatistics']);
    Route::get('/report/trends', [ReportController::class, 'efficiencyTrends']);
    Route::get('/report/environment', [ReportController::class, 'environmentalFactors']);
    Route::get('/report/recent', [ReportController::class, 'recentWeatherData']);
    });
