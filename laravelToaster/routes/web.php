<?php
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentsController;
use App\Models\Students;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/create', [StudentsController::class, 'create']);
Route::post('/students/create', [StudentsController::class, 'store']);


Route::get('notification', [NotificationController::class, 'index']);
Route::get('notification/{type}', [NotificationController::class, 'notification'])->name("notification");





