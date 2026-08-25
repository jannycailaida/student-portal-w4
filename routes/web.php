<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ContactController;

Route::get('/', fn () => view('home'));
Route::get('/about', fn () => view('about'));
Route::resource('courses', CourseController::class);
Route::get('/contact', ContactController::class)->name('contact');