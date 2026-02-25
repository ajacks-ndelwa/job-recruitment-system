<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});


route::get('/home',[HomeController::class,'home'])->name('home');
route::get('/vacancy',[HomeController::class,'vacancy'])->name('vacancy');
route::get('/register',[HomeController::class,'register'])->name('register');
route::get('/login',[HomeController::class,'login'])->name('login');



route::get('/admin_dashboard',[HomeController::class,'admin_dashboard'])->name('admin_dashboard');
route::get('/add_job',[HomeController::class,'add_job'])->name('add_job');
route::post('/post_job',[HomeController::class,'post_job'])->name('post_job');
route::get('/view_jobs',[HomeController::class,'view_jobs'])->name('view_jobs');



route::get('/candidate_dashboard',[HomeController::class,'candidate_dashboard'])->name('candidate_dashboard');
route::get('/panelist_dashboard',[HomeController::class,'panelist_dashboard'])->name('panelist_dashboard');



route::post('/add_register',[HomeController::class,'add_register'])->name('add_register');
route::post('/auth_login',[HomeController::class,'auth_login'])->name('auth_login');
route::post('/logout',[HomeController::class,'logout'])->name('logout');
