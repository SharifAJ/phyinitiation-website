<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::middleware('auth')->group(function () {
    Route::get('/quizzes/foundations', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/foundations', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/results/{attempt}', [QuizController::class, 'result'])->name('quizzes.result');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::get('/{page}', [PageController::class, 'show'])
    ->whereIn('page', ['about', 'notes', 'classes', 'gallery', 'blog'])
    ->name('pages.show');
