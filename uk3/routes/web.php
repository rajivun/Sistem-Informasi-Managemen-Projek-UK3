<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{GuestController, AuthController, AppController};
use App\Http\Middleware\EnsureActiveRole;

Route::view('/', 'home');
// Guest (tanpa login): kirim dokumen dan cek status dengan kode. Berkas tetap privat (hanya bisa dibuka setelah login).
Route::get('/guest/kirim', [GuestController::class, 'form']);
Route::post('/guest/kirim', [GuestController::class, 'store'])->middleware('throttle:5,1');
Route::get('/guest/sukses', [GuestController::class, 'sukses']);
Route::get('/guest/status', [GuestController::class, 'status'])->middleware('throttle:30,1');
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth', EnsureActiveRole::class])->group(function () {
    Route::get('/dashboard', [AppController::class, 'dashboard']);
    Route::get('/dokumen', [AppController::class, 'docForm']);
    Route::post('/dokumen', [AppController::class, 'docStore']);
    Route::get('/arsip', [AppController::class, 'arsip']);
    Route::get('/arsip/{doc}', [AppController::class, 'arsipShow']);
    Route::get('/arsip/{doc}/berkas', [AppController::class, 'berkas']);
    Route::post('/arsip/{doc}/review', [AppController::class, 'review']);
    Route::delete('/arsip/{doc}', [AppController::class, 'docDelete']);
    Route::redirect('/tracker', '/arsip');
    Route::get('/inventory', [AppController::class, 'inventory']);
    Route::post('/inventory', [AppController::class, 'itemStore']);
    Route::get('/inventory/{item}/edit', [AppController::class, 'itemEdit']);
    Route::put('/inventory/{item}', [AppController::class, 'itemUpdate']);
    Route::delete('/inventory/{item}', [AppController::class, 'itemDelete']);
    Route::post('/inventory/{item}/pinjam', [AppController::class, 'loanStore']);
    Route::post('/peminjaman/{loan}/selesai', [AppController::class, 'loanDone']);
});
