<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\PageController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;


Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/faqs', [PageController::class, 'about'])->name('faqs');
Route::get('/pricing', [PageController::class, 'courses'])->name('pricing');
Route::get('/blog', [PageController::class, 'results'])->name('blog');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/signup',[PageController::class,'signup'])->name('signup');


Route::get('/blog_detail', function () {
    return view('blog_detail');
})->name('blogdetail');

// usercontroller

Route::get('/', [UserController::class, 'home'])->name('home');
Route::get('/user-pricing', [UserController::class, 'courses'])->name('user-pricing');
Route::get('/history', [UserController::class, 'history'])->name('history');
Route::get('/payment', [UserController::class, 'payment'])->name('payment');
Route::get('/support-ticket', [UserController::class, 'supportTicket'])->name('support-ticket');

// profile controller

Route::get('/profile-setting', [ProfileController::class, 'profileSetting'])
    ->name('profile-setting');
Route::get('/change-password', [ProfileController::class, 'changePassword'])
    ->name('change-password');

