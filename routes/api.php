<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ProductController; 
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;



// Route::apiResource('stores', StoreController::class); 
// Route::apiResource('employees', EmployeeController::class);
// Route::apiResource('products', ProductController::class); 
// Route::apiResource('categories', CategoryController::class);

// Route::apiResource('employees', EmployeeController::class);
// Route::apiResource('stores', StoreController::class);


// Route::apiResource('students', StudentController::class);
// Route::apiResource('subjects', SubjectController::class);
//Route::apiResource('enrollments', EnrollmentController::class);
Route::apiResource('students', StudentController::class);


// route::get("/students", [StudentController::class,"index"]); //fetch all
// route::get("/students/{id}", [StudentController::class,"show"]); //fetch single
// route::post("/student", [StudentController::class,"store"]); // create
// route::put("/students/{id}", [StudentController::class,"update"]); //update
// Route::delete('/delete-students/{id}', [StudentController::class, 'destroy']); //delete

Route::post('/login', [AuthController::class, 'login'])->name('user.login');
Route::post('/signup', [AuthController::class, 'signup'])->name('user.signup');


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('user.show');
    Route::get('/authenticated-user', [UserController::class, 'authenticated_user'])->name('user.authenticated');
    Route::post('/users', [UserController::class, 'store'])->name('user.store');
});




 











//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
