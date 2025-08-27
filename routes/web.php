<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
    Route::get('post/index',[PostController::class,'index'])->name('posts');
    Route::get('post/create',[PostController::class,'create'])->name('post.create');
    Route::post('post/store',[PostController::class,'store'])->name('post.store');
    
    Route::get('contact/index',[ContactController::class,'index'])->name('contact.index');
    Route::post('contact/store',[ContactController::class,'store'])->name('contact.store');
});

require __DIR__.'/auth.php';

Route::get('index',[HomeController::class,'index'])->name('index');

// Route::get('index', function()
// {
// return view('index');
// });

Route::get('about/index',[AboutController::class,'index'])->name('about.index');
Route::get('about/create',[AboutController::class,'create'])->name('about.create');
Route::post('about/store',[AboutController::class,'store'])->name('about.store');


