<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Models\User;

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

Route::get('/factory', function () {
    User::factory(10)->create();
});

Route::get('/articles', [ArticleController::class, 'index']);

Route::get('/article/{id}',[ArticleController::class, 'index3']);

Route::get('/article2',[ArticleController::class, 'getOneArticle']);

Route::get('index',[TestController::class, 'index']);

Route::get('show/{id?}',[TestController::class, 'show']);

Route::post('posts',[TestController::class, 'store']);

Route::get('posts/create',[TestController::class, 'create']);

Route::get('edit_posts/{id}',[TestController::class, 'edit']);

Route::post('update_post/{id}',[TestController::class, 'update']);

Route::get('delete_post/{id}',[TestController::class, 'destroy']);

Route::post('login',[AuthController::class,'login']);
Route::post('register',[AuthController::class,'register']);

Route::get('login_form',[AuthController::class,'login_form']);
Route::get('register_form',[AuthController::class,'register_form']);
