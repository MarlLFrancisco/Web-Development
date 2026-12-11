<?php

use App\Http\Controllers\CalculateController;
use App\Http\Controllers\NinjagoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Run Server for mult devices
// php artisan serve --host=0.0.0.0 --port=8000

// Look for UserController.php -------------------------------------------------------------
// Grid & Icon Button
// Route::get('/', [UserController::class, 'create']);

// Group routes
Route::group(['prefix' => 'user'], function(){
    // Hyperlink - Static Value
    Route::get('/', [UserController::class, 'user'])->name('userPage');

    // Hyperlink - Dynamic Value from URL
    // Route::get('/{id}', [UserController::class, 'userDynamic'])->name('userDynamicPage');
        // {id} means dynamicm. Value is passed in userID()
        // that is taken from user(), recieved by {id} via route()

    // Hyperlink - Output
    Route::get('/id/{id}', [UserController::class, 'userID'])->name('userID');

    // Pass multiple values
    Route::get('/edits/{id}/{name}',[UserController::class, 'userEdits']);
        // order matters

    // Pass via array ([])
    Route::get('/edit/{id}', [UserController::class, 'userEdit'])->name('userEdit');

    // DB Config - Nov 11 FTF Demo
    Route::get('/add', [UserController::class, 'addUserView']);
    Route::post('/add', [UserController::class, 'addUser'])->name('user.submit');
});

// Bootstrap Forms - Oct 14 FTF Demo 
Route::get('/form', [UserController::class, 'form'])->name('userForm');

// Blade Templating - Oct 28 FTF Demo 
Route::get('sample', [UserController::class, 'sample'])->name('sampleMarquee');

// Calculator (Assignment 2) - Nov 4 FTF Demo
Route::get('simple', [CalculateController::class,'index']);
Route::post('simple', [CalculateController::class,'compute'])->name('compute.submit');

// Table of User Records - Nov 27 OL Demo
Route::get('/users', [UserController::class, 'usersView'])->name('users.list');


// NINBLOG - ASSIGNMENT 2 --------------------------------------------------------------------
// Look for NinjagoController.php 
Route::group(['prefix' => '/ninjago'], function() {
    Route::get('/users', [NinjagoController::class, 'showUserList'])->name('userList.show');
    Route::post('/users', [NinjagoController::class, 'addUser'])->name('userList.submit');

    Route::get('/create', [NinjagoController::class, 'showCreate'])->name('create.show');
    Route::post('/create', [NinjagoController::class, 'addBlog'])->name('blog.submit');

    Route::get('/blogs', [NinjagoController::class, 'showBlogs'])->name('blogs.show');
    // Pricing Page (Assignment 1) 
    Route::get('/pricing', [NinjagoController::class, 'showPricing'])->name('pricing.show');
});


// FALLBACK ROUTES - a custom built page in 404 not found 
// Route::fallback(function(){
//     return "404 :< Route not exists";
// });
// 


// ACTIVITY 1: ----------------------------------------------------------------
// add image in fallback
// insert the img in public folder
// Route::fallback(function(){
//     return "
//             <h1> :< 404 :< </h1>
//             <h2> Route not exists </h2>
//             <img src = '/brownie.jpg' width = '1000px' height = '500px' >
//             ";
// });



// SEPT 23, 2026 ROUTING LESSON CONTINUATION ----------------------------------
// this Redirects us to a certain page
// UX for users who need not know what 404 means
/*
Route::fallback( function() {
    return redirect()->route('samplePage');
});
*/


// Using a 'name' for blade.php files
// Laravel automatically looks inside the `resources/views` 
// for 'admin.blade.php'
Route::fallback( function() {
    /* return view('admin'); */
// Moving the admin file to 'admin' folder
    return view('admin.admin'); // identifies parent folder in path 
});

// PHP Operators
/*
    $age = 0; is example of data declaration
    = is assignment 
    == is conditional
    === is strict comparison (same data type and value)
*/