<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('services', function () {
    return view('services');
})->name('services');

Route::get('pricing', function () {
    return view('pricing');
})->name('pricing');

Route::get('contact', function () {
    return view('contact');
})->name('contact');
