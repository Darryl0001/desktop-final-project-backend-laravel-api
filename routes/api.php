<?php

use App\Http\Controllers\ActionHistoryController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;


Route::get('alerts', [AlertController::class, 'index']);
Route::post('alerts', [AlertController::class, 'store']);
Route::get('alerts/{alert}', [AlertController::class, 'show'])->whereNumber('alert');
Route::post('alerts/{alert}/resolve', [AlertController::class, 'resolve'])->whereNumber('alert');

Route::get('notifications', [NotificationController::class, 'index']);
Route::patch('notifications/read-all', [NotificationController::class, 'markAllRead']);
Route::patch('notifications/{notification}/read', [NotificationController::class, 'markRead'])->whereNumber('notification');

Route::get('action-history', ActionHistoryController::class);
Route::get('settings', [SettingsController::class, 'show']);
Route::put('settings', [SettingsController::class, 'update']);
