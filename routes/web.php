<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return view('welcome');
});
Route::get('/booking', function () {
    return view('booking');
});
Route::get('/milestones', function () {
    return view('milestones');
});
Route::get('/legacy', function () {
    return view('legacy');
});

