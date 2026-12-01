<?php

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

Route::get('/contact', [ContactController::class, 'legacyForm'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'legacyStore'])->name('contact.store');

Route::resource('contacts', ContactController::class);
Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
