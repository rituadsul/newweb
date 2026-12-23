<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\MessageServiceController;
use App\Http\Controllers\DiscountServiceController;
use App\Http\Controllers\ProductController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/',function(){
    return view('login');
})->name('login');




Route::get('/register',function(){
    return view('register');
})->name('register');



Route::post('/submit',[UserController::class,'index'])->name('formsubmit');

Route::post('/signin',[UserController::class,'login'])->name('signin');

Route::get('/signin', function () {
    return view('login');
});

Route::post('/save',[ApplicationController::class,'index'])->name('createform');


Route::get('message',[MessageServiceController::class,'index']);

Route::get('discount',[DiscountServiceController::class,'index']);

Route::post('addproduct',[ProductController::class,'store'])->name('addproduct');

Route::get('product',function() { return view('product'); });