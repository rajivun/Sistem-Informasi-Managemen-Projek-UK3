<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{GuestController,AuthController,AppController};

Route::view('/', 'home');
Route::get('/guest/kirim', [GuestController::class, 'form']);
Route::post('/guest/kirim', [GuestController::class, 'store']);
Route::get('/guest/status', [GuestController::class, 'status']);
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AppController::class, 'dashboard']);
    Route::get('/dokumen', [AppController::class, 'docs']);
    Route::post('/dokumen', [AppController::class, 'docStore']);
    Route::post('/dokumen/{doc}/review', [AppController::class, 'review']);
    Route::get('/tracker', [AppController::class, 'tracker']);
    Route::post('/tracker', [AppController::class, 'taskStore']);
    Route::post('/tracker/{task}', [AppController::class, 'taskStatus']);
    Route::get('/inventory', [AppController::class, 'inventory']);
    Route::post('/inventory', [AppController::class, 'itemStore']);
    Route::delete('/inventory/{item}', [AppController::class, 'itemDelete']);
});
