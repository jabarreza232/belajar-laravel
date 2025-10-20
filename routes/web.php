<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [LoginController::class, 'index'])->name('login');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::post('/login', [LoginController::class, 'authenticate'])->name('login_proccess');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//-- Employee Routes --//

Route::get('/employee', [EmployeeController::class, 'index'])->name('employee');

Route::get('/employee/create', [EmployeeController::class, 'create'])->name('emp_create');

Route::post('/employee/store', [EmployeeController::class, 'store'])->name('emp_store');

Route::delete('/employee/delete/{id}', [EmployeeController::class, 'delete'])->name('emp_delete');

//-- Position Routes --//
Route::get('/position', [PositionsController::class, 'index'])->name('position');
Route::get('/position/create', [PositionsController::class, 'create'])->name('position_create');
Route::post('/position/store', [PositionsController::class, 'store'])->name('position_store');
Route::delete('/position/delete/{id}', [PositionsController::class, 'delete'])->name('position_delete');
