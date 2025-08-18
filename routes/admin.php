<?php

use App\Http\Controllers\admin\AdminCourseController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\AdminLessonController;
use App\Http\Controllers\admin\AdminPostController;
use App\Http\Controllers\admin\AdminUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('auth')->group(function(){

       Route::get('/dashboard' , [AdminDashboardController::class,'index'])->name('dashboard');
        
        // ----------------------------------- Admin  ---------------------------------------
      Route::resource('/post' , AdminPostController::class);
      Route::resource('/courses' , AdminCourseController::class);
      Route::resource('/user' , AdminUserController::class);
      Route::resource('/lessons' , AdminLessonController::class);
});


