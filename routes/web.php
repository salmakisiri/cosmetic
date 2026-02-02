<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    return view('home');
});



Route::get('/services', function () {
    return view('services');
});


Route::get('/product', function () {
    return view('product');

});

Route::get('/gallery', function () {
    return view('gallery');
});


Route::get('/contact', function () {
    return view('contact');
});


