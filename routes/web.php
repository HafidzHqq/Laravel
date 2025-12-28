<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/home', [HomeController::class, 'index']);

Route::get('/blog', function () {
    return view('blog' , ['title' => 'Blog']);
});

 
Route::get('/contact', function () {
    return view('contact' , ['title' => 'Contact Me']);
});

Route::get('/about', function () {
    return view('about', ['title' => 'About']);
});