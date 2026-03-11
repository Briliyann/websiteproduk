<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KomentarFotoController;
use App\Models\Foto;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
             return redirect('/admin/dashboard');
        }
        $fotos = Foto::latest()->get();
        return view('dashboard', compact('fotos'));
    })->name('dashboard');

    // Route for viewing photo details and comments (accessible by both admin and user)
    Route::get('/foto/{foto}', [KomentarFotoController::class, 'show'])->name('fotos.show');
    Route::post('/foto/{foto}/komentar', [KomentarFotoController::class, 'store'])->name('fotos.komentar.store');
    
    Route::middleware('can:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            $fotos = Foto::latest()->get();
            return view('admin.dashboard', compact('fotos'));
        })->name('dashboard');
        
        Route::resource('fotos', \App\Http\Controllers\Admin\FotoController::class);
    });
});
