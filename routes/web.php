<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\RecordedClassController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
Route::get('/notes/{note:slug}', [NoteController::class, 'show'])->name('notes.show');
Route::get('/classes', [RecordedClassController::class, 'index'])->name('classes.index');
Route::get('/classes/{recordedClass:slug}', [RecordedClassController::class, 'show'])->name('classes.show');
Route::get('/classes/{recordedClass:slug}/video', [RecordedClassController::class, 'video'])->middleware('auth')->name('classes.video');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{post:slug}', [PageController::class, 'post'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');

Route::middleware('auth')->group(function () {
    Route::get('/notes/{note:slug}/download', [NoteController::class, 'download'])->name('notes.download');
    Route::get('/quizzes/{quiz:slug}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz:slug}', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/results/{attempt}', [QuizController::class, 'result'])->name('quizzes.result');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/{section}', [AdminController::class, 'index'])->name('section');
    Route::post('/{section}', [AdminController::class, 'store'])->name('store');
    Route::delete('/{section}/{item}', [AdminController::class, 'destroy'])->name('destroy');
    Route::post('/students/{user}/password', [AdminController::class, 'resetPassword'])->name('students.password');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});
