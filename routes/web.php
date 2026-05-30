<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// // named route
Route::get('/Home', function () {
    return view('hello');
})->name('hello');

// Route::get('/hello/firstpost', function () {
//     return view('firstpost');
// })->name('firstpost');

// route group  
Route::get('/hello/{id}', function ($id) {
    return "<h1>Post ID: ". $id ."</h1>";
})->where('id', '[0-9]+');

Route::prefix('hello')->group(function(){

    Route::get('/firstpost', function(){
        return view('firstpost');
    });

    Route::get('/secondpost', function(){
        return view('secondpost');
    });
});

Route::fallback(function(){
    
    return view('404');
});