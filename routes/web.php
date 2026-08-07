<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::view('register', 'auth.register')->name('register');
Route::post('registerSave',[UserController::class,'register'])->name('registerSave');



Route::view('signin','auth.signin')->name('signin');
Route::post('loginMatch',[UserController::class,'signin'])->name('loginMatch');
            // route                             Method


Route::get('dashboard',[UserController::class,'dashboardPage'])->name('dashboard');
Route::get('attendance',[UserController::class,'attendancePage'])->name('attendance');
Route::get('payroll',[UserController::class,'payrollPage'])->name('payroll');
Route::get('leave',[UserController::class,'leavePage'])->name('leave');
Route::get('settings',[UserController::class,'settingsPage'])->name('settings');
Route::get('logout',[UserController::class,'logout'])->name('logout');

                    //  EMPLOYEES CONTROLLER ROUTES 

Route::get('employees',[EmployeeController::class,'index'])->name('employees');
Route::get('employees/add',[EmployeeController::class,'create'])->name('employees.add');
Route::post('employees',[EmployeeController::class,'store'])->name('employees.store');
Route::get('employees/{employees}',[EmployeeController::class,'show'])->name('employees.show');
Route::get('employees/{employees}/edit',[EmployeeController::class,'edit'])->name('employees.edit');
Route::put('employees/{employees}',[EmployeeController::class,'update'])->name('employees.update');
Route::delete('employees/{employees}',[EmployeeController::class,'destroy'])->name('employees.destroy');
