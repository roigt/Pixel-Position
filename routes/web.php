<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;



Route::get('/',[JobController::class,'index'])->name('jobs.index');

Route::get('/jobs/create',[JobController::class,'create'])
    ->name('jobs.create')
    ->middleware('auth');
Route::post('/jobs/store',[JobController::class,'store'])
    ->name('jobs.store')
    ->middleware('auth');


Route::get('/search',SearchController::class);
Route::get('/tags/{tag:name}',TagController::class);

//authentication

Route::middleware(['guest'])->group(function () {
    Route::get('/register',[RegisteredUserController::class,'create'])->name('registeredUser.create');
    Route::post('/register',[RegisteredUserController::class,'store'])->name('registeredUser.store');
    Route::get('/login',[SessionController::class,'create'])->name('session.create');
    Route::post('/login',[SessionController::class,'store'])->name('session.store');
});

Route::delete('/login',[SessionController::class,'destroy'])
    ->name('session.destroy')
    ->middleware('auth');
