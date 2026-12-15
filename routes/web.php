<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::match(['GET', 'POST'], '/_boost/browser-logs', function (Request $request) {
    if ($request->isMethod('GET')) {
        return response()->json(['status' => 'ok']);
    }

    return response()->json(['status' => 'logged']);
})->name('boost.browser-logs');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/students/data', [StudentController::class, 'data'])->middleware('can:manage-students')->name('students.data');
    Route::resource('students', StudentController::class)->middleware('can:manage-students');
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::resource('courses', CourseController::class);
});

Route::get('/contact', [ContactController::class, 'legacyForm'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'legacyStore'])->name('contact.store');

Route::resource('contacts', ContactController::class);
