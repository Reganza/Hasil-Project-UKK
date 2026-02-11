<?php

use App\Http\Controllers\Student\AspirationController as StudentAspiration;
use App\Http\Controllers\Admin\AspirationController as AdminAspiration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminAspirationController;
use App\Http\Controllers\AspirationController;
use App\Http\Controllers\StudentDashboardController;
use App\Models\Student;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    // STUDENT
    Route::middleware('role:student')->prefix('student')->group(function () {
        Route::resource('student', StudentAspiration::class);
    });

    // ADMIN
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::resource('admin', AdminAspiration::class);
    });

});


// Route::middleware(['auth'])->group(function () {

//     Route::middleware('role:student')->group(function () {

//         Route::resource('siswa', AdminAspirationController::class)
//             ->only(['create', 'store']);
//     });

//     Route::middleware('role:admin')->group(function () {

//         Route::resource('admin', AdminAspirationController::class);
//     });

// });

// Route::group(['middleware' => ['auth','role:admin']], function(){

//     Route::resource('kategori', KategoriController::class);

//     // route admin lainnya

// });


// Route::group(['middleware' => ['auth','role:student']], function(){

//     Route::resource('aspirasi', AspirasiController::class);

//     // route student lainnya

// });

// Route::resource('', )