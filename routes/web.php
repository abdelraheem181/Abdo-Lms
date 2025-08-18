<?php

use App\Http\Controllers\website\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\website\CourseController;
use App\Http\Controllers\website\LessonController;
use App\Http\Controllers\website\PaymentController;
use App\Http\Controllers\website\PostController;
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

Route::get('/change-lang/{locale}', function ($locale) {

    app()->setLocale($locale);
    session()->put('locale', $locale);

    return back();
})->name('change.lang');


/*------------------------ All Courses ---------------------*/
Route::get('/' , [CourseController::class, 'index'])->name('course.index');
Route::get('all' , [CourseController::class, 'all'])->name('course.all');

Route::get('course/{id}' , [CourseController::class , 'show'])->name('course.show');
/*---------------------- Lesson ------------------------------*/
Route::get('lesson/{id}' , [LessonController::class , 'index'])->name('lesson.index');



/*-------------------- search -----------------------------*/
/*Route::resource('/comment' , CommentController::class);*/
/*Route::post('/comments', 'CommentController@store');*/
 Route::post('/search' , [PostController::class , 'search'])->name('search');
 Route::get('/about' , [PostController::class , 'about'])->name('about');


/*-------------------------------------------------------------*/
Route::resource('posts', PostController::class)->only(['index' , 'show']);

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::middleware('auth')->group(function () {
   
   Route::get('buy-course/{id}' , [CourseController::class , 'buyCourse'])->name('buy.course');
    Route::post('/comment' , [CommentController::class , 'store'])->name('comment.store');
    Route::delete('comment/{id}' , [CommentController::class , 'destroy'])->name('comment.destroy');
    /*---------------------------------------------------------------*/
    /*Route::resource('comments', CommentController::class);*/
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::any('success' , [PaymentController::class , 'success'])->name('success-url');
Route::any('cancel' , [PaymentController::class , 'cancel'])->name('cancel-url');




require __DIR__.'/auth.php';

require __DIR__.'/admin.php';
