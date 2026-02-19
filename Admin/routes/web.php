<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;

Route::get('/', function () {
    return redirect('/admin/dashboard');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/employees', [EmployeeController::class, 'index'])->name('admin.employees');
Route::post('/admin/employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
// IMPORTANT: payslip-users route must be BEFORE {id}/data route to avoid route conflict
Route::get('/admin/employees/payslip-users', [EmployeeController::class, 'getPayslipUsers'])->name('admin.employees.payslip-users');
Route::get('/admin/employees/{id}/data', [EmployeeController::class, 'getData'])->name('admin.employees.data');
Route::put('/admin/employees/{id}', [EmployeeController::class, 'update'])->name('admin.employees.update');
Route::delete('/admin/employees/{id}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');

Route::get('/admin/departments', [DepartmentController::class, 'index'])->name('admin.departments.index');
Route::post('/admin/departments', [DepartmentController::class, 'store'])->name('admin.departments.store');
