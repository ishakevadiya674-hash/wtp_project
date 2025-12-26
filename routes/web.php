<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
Route::get('/home', [HomeController::class, 'index'])->middleware('auth');
Route::get('/', [ContactController::class, 'index'])->name('index');
Route::view('/about', 'about')->name('about');

Route::get('/contact', [ContactController::class, 'Contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/login', [TestController::class, 'loginForm'])->name('login');
Route::post('/login', [TestController::class, 'login']);

Route::get('/register', [TestController::class, 'registerForm'])->name('register');
Route::post('/register', [TestController::class, 'register']);

Route::post('/logout', [TestController::class, 'logout'])->middleware('auth')->name('logout');