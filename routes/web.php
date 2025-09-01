<?php

use App\Http\Controllers\QouteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\BlogController;


Route::get('/', [QouteController::class, 'index'])->name('home');
Route::post('/submit', [QouteController::class, 'store'])->name('form.submit');
Route::get('/layanan', [BlogController::class, 'layanan'])->name('layanan');
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');



Route::get('/', function () {
    return view('home');
});
// routes/web.php
Route::get('/services', function () {
    return view('services');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/produk', function () {
    return view('produk');
});  
Route::get('/id', function () {
    return view('id');
});
Route::get('/printer', function () {
    return view('printer');
});
Route::get('/scanner', function () {
    return view('scanner');
});
Route::get('/karbon', function () {
    return view('karbon');
});
Route::get('/layanan', function () {
    return view('layanan');
});
