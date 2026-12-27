<?php

use App\Http\Controllers\UserController;
use App\Models\User;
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

//Route::get('/', function () {
//    return view('welcome');
//});

Route::resource('exam' , \App\Http\Controllers\ExamController::class );
Route::resource('question' , \App\Http\Controllers\QuestionController::class );


Route::get('/login' ,[ UserController::class , 'loginView'])->name('login');
Route::post('/login' ,[ UserController::class , 'login'])->name('postLogin');
Route::get("/register" , [UserController::class , 'registerView'])->name("register");
Route::get("/get-code" , [UserController::class , 'registerGetCode'])->name("registerGetCode");
Route::post("/get-code" , [UserController::class , 'postRegisterGetCode'])->name("registerGetCode");
Route::post("/register" , [UserController::class , 'register'])->name("postRegister");