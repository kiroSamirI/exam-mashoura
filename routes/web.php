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

Route::get('/admin/login', [\App\Http\Controllers\AdminAuthController::class, 'loginView'])->name('admin.login');
Route::post('/admin/login', [\App\Http\Controllers\AdminAuthController::class, 'login'])->middleware('throttle:20,1')->name('admin.login.submit');
Route::post('/admin/logout', [\App\Http\Controllers\AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->group(function () {
    Route::resource('exam', \App\Http\Controllers\ExamController::class)->except(['show', 'update']);
    Route::resource('question', \App\Http\Controllers\QuestionController::class);
});

Route::resource('exam', \App\Http\Controllers\ExamController::class)->only(['show', 'update']);

Route::controller(\App\Http\Controllers\ExamManagementController::class)
    ->middleware('admin')
    ->prefix('exam/{exam}')
    ->where(['exam' => '[0-9]+', 'question' => '[0-9]+'])
    ->group(function () {
        Route::patch('status', 'status')->name('exam.status');
        Route::get('questions', 'index')->name('exam.questions.index');
        Route::get('questions/create', 'create')->name('exam.questions.create');
        Route::post('questions', 'store')->name('exam.questions.store');
        Route::get('questions/{question}/edit', 'edit')->name('exam.questions.edit');
        Route::put('questions/{question}', 'update')->name('exam.questions.update');
        Route::delete('questions/{question}', 'destroy')->name('exam.questions.destroy');
    });


Route::get('/login' ,[ UserController::class , 'loginView'])->name('login');
Route::post('/login' ,[ UserController::class , 'login'])->name('postLogin');
Route::get("/register" , [UserController::class , 'registerView'])->name("register");
Route::get("/get-code" , [UserController::class , 'registerGetCode'])->name("registerGetCode");
Route::post("/get-code" , [UserController::class , 'postRegisterGetCode'])->name("registerGetCode");
Route::post("/register" , [UserController::class , 'register'])->name("postRegister");