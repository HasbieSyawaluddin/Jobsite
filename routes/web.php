<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Models\Job;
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

// Route::get('/', function () {
//     return view('pages.index');
// })-> name('welcome');


// Route::post('/welcome', [UserController::class, 'register'])->name('/');

Route::get('/', function () {
    return view('pages.index');
})-> name('index');

Route::get('/user-login',[AuthController::class, 'index'])->name('login');
Route::post('/user-login',[AuthController::class, 'login']);
Route::get('/user-register',[AuthController::class, 'register'])->name('register');
Route::post('/user-register',[AuthController::class, 'create']);
Route::get('/verify/{verify_key}',[AuthController::class, 'verify']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
Route::get('/perusahaan-login',[CompanyController::class, 'index']);
Route::post('/perusahaan-login',[CompanyController::class, 'login'])->name('logincompany');
Route::get('/perusahaan-register',[CompanyController::class, 'register'])->name('registercompany');
Route::post('/perusahaan-register',[CompanyController::class, 'create']);
Route::get('/verify-perusahaan/{verify_key}',[CompanyController::class, 'verify']);
Route::get('/',[JobController::class, 'index']);
Route::get('/detail/{id}',[JobController::class, 'detail'])->name('detail');
Route::post('/apply',[JobController::class,'apply'])->name('apply');
Route::get('/acc/{id}', [JobController::class,'acc'])->name('acc');
Route::get('/profile',[ProfileController::class,'index'])->name('profile');
Route::get('/user-profile',[ProfileController::class,'user'])->name('up');
Route::get('/search',[JobController::class,'search'])->name('search');

Route::group(['middleware' => ['companies']], function () {
    Route::get('/posting', [JobController::class, 'form']);
    Route::post('/posting',[JobController::class, 'create'])->name('posting');
    Route::post('/logoutcompany',[CompanyController::class, 'logout'])->name('logoutcompany'); 
});


// Route::post('layout/user/login', [UserController::class, 'login'])->name('welcome');