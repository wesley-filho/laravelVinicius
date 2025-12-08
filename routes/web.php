<?php

use App\Http\Controllers\Admin\DisciplinaController;
use App\Http\Controllers\Admin\TurmaController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('disciplinas', DisciplinaController::class);
    Route::resource('turmas', TurmaController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::get('notas', [NotaController::class, 'index'])->name('notas.index');
    Route::get('notas/{nota}/edit', [NotaController::class, 'edit'])->name('notas.edit');
    Route::put('notas/{nota}', [NotaController::class, 'update'])->name('notas.update');
    Route::delete('notas/{nota}', [NotaController::class, 'destroy'])->name('notas.destroy');
    
    Route::middleware(['professor'])->group(function () {
        Route::get('notas/create', [NotaController::class, 'create'])->name('notas.create');
        Route::post('notas', [NotaController::class, 'store'])->name('notas.store');
    });
});