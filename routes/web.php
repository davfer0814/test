<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\ControllerArticle;
use App\Http\Controllers\ControllerHome;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ControllerHome::class, 'index']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::get('/posts/{post}/', [PostController::class, 'show']);


Route::get('/articulos/{id}', [ControllerArticle::class, 'show']);
