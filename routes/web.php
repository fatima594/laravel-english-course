<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\DetailsController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TrainingController;
use App\Models\AboutSection;
use App\Models\Activity;
use App\Models\Program;
use App\Models\Category;
use App\Models\Post;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\PaymentController;
use App\Models\Training;

Route::get('/', function () {
     $about_us=AboutSection::all();
      $programs=Program::all();
      $categories=Category::all();
      $activities=Activity::all();
      $posts=Post::all();
      $trainings=Training::all();

    return view('user.master' , compact('about_us' , 'programs' , 'categories' , 'activities' , 'posts' , 'trainings'));
});


Route::get('category/{categoryId}', [DetailsController::class , 'indexByCategory'])->name('posts.indexByCategory');


Route::get('/process-payment/{training}', [PaymentController::class, 'processPayment'])
    ->middleware('auth')
    ->name('process.payment');
Route::get('/payment/success' , [PaymentController::class , 'success'])->name('payment.success');
Route::get('/payment/cancel' , [PaymentController::class , 'cancel'])->name('payment.cancel');


Route::get('/featurePrograms' , function(){
 $programs=Program::all();
    return view('user.featurePrograms' , compact('programs'));
});

// عرض النموذج
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');


Route::get('/category/ajax/{slug}', [CategoryController::class, 'ajaxByCategory'])->name('category.ajaxByCategory');



Route::get('program' , function (){
    return view('user.featurePrograms');
});

// Admin routes with prefix 'admin'
Route::prefix('admin')->name('admin.')->group(function () {
    // Show admin login form
    Route::get('/login', [DashboardController::class, 'showLoginForm'])->name('login');
    // Handle admin login
    Route::post('/login', [DashboardController::class, 'adminlogin'])->name('login.submit');
    // Show admin registration form
    Route::get('/register', [DashboardController::class, 'showRegistrationForm'])->name('register');
    // Handle admin registration
    Route::post('/register', [DashboardController::class, 'adminregister'])->name('register.submit');


    Route::middleware('auth:admin')->group(function () {
        // Show admin dashboard
    Route::get('/index', [DashboardController::class, 'dashboard'])->name('index');


      // controller/AboutController
    Route::get('about' , [AboutController::class , 'index'])->name('about.index');
    Route::get('about/create', [AboutController::class , 'create'])->name('about.create');
    Route::post('about', [AboutController::class , 'store'])->name('about.store');
    Route::get('about/{id}/edit' , [AboutController::class , 'edit'])->name('about.edit');
    Route::put('about/{about}', [AboutController::class , 'update'])->name('about.update');
    Route::get('about/{id}' , [AboutController::class , 'show'])->name('about.show');
    Route::delete('about/{about}', [AboutController::class , 'destroy'])->name('about.destroy');

      // controller/ProgramController

    Route::get('program' , [ProgramController::class , 'index'])->name('program.index');
    Route::get('program/create' , [ProgramController::class , 'create'])->name('program.create');
    Route::post('program' , [ProgramController::class , 'store'])->name('program.store');
    Route::get('program/{id}/edit' , [ProgramController::class , 'edit'])->name('program.edit');
    Route::put('program/{program}',[ProgramController::class, 'update'])->name('program.update');
    Route::get('program/{id}' , [ProgramController::class , 'show'])->name('program.show');
    Route::delete('program/{id}' , [ProgramController::class , 'destroy'])->name('program.destroy');

      // controller/CategoryController

      Route::get('category' , [CategoryController::class , 'index'])->name('category.index');
      Route::get('category/create' , [CategoryController::class, 'create'])->name('category.create');
      Route::post('category', [CategoryController::class , 'store'])->name('category.store');
      Route::get('category/{category}/edit' , [CategoryController::class,'edit'])->name('category.edit');
      Route::put('category/{id}' , [CategoryController::class,'update'])->name('category.update');
      Route::get('category/{category}' , [CategoryController::class , 'show'])->name('category.show');
      Route::delete('category/{category}' , [CategoryController::class , 'destroy'])->name('category.destroy');

      // controller/StudentActivityController

      Route::get('activity' , [ActivityController::class , 'index'])->name('activity.index');
      Route::get('activity/create', [ActivityController::class , 'create'])->name('activity.create');
      Route::post('activity' , [ActivityController::class , 'store'])->name('activity.store');
      Route::get('activity/{id}/edit' , [ActivityController::class , 'edit'])->name('activity.edit');
      Route::put('activity/{studentactivity}' , [ActivityController::class , 'update'])->name('activity.update');
      Route::get('activity/{id}' , [ActivityController::class , 'show'])->name('activity.show');
      Route::delete('activity/{id} ' , [ActivityController::class , 'destroy'])->name('activity.destroy');


            // controller/PostController

      Route::get('post' , [PostController::class  , 'index'])->name('post.index');
      Route::get('post/create' , [PostController::class , 'create'])->name('post.create');
      Route::post('post' , [PostController::class , 'store'])->name('post.store');
      Route::get('post/{id}/edit' , [PostController::class, 'edit'])->name('post.edit');
      Route::put('post/{post}' , [PostController::class , 'update'])->name('post.update');
      Route::get('post/{slug}' , [PostController::class , 'show'])->name('post.show');
      Route::delete('post/{id}' , [PostController::class , 'destroy'])->name('post.destroy');


                  // controller/TrainingController

     Route::get('training' , [TrainingController::class , 'index'])->name('training.index');
     Route::get('training/create' , [TrainingController::class , 'create'])->name('training.create');
     Route::post('training' , [TrainingController::class , 'store'])->name('training.store');
     Route::get('training/{id}/edit' , [TrainingController::class , 'edit'])->name('training.edit');
     Route::put('training/{training}' , [TrainingController::class , 'update'])->name('training.update');
     Route::get('training/{id}' , [TrainingController::class , 'show'])->name('training.show');
     Route::delete('training/{id}' , [TrainingController::class , 'destroy'])->name('training.destroy');

});

});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
