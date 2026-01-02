<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return redirect('/admin/dashboard');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/employees', [EmployeeController::class, 'index'])->name('admin.employees');
Route::post('/admin/employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
Route::put('/admin/employees/{id}', [EmployeeController::class, 'update'])->name('admin.employees.update');
Route::delete('/admin/employees/{id}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');

// Test route to verify database connection
Route::get('/test-db', function() {
    try {
        $count = \DB::table('users')->count();
        return response()->json([
            'success' => true,
            'message' => 'Database connected!',
            'user_count' => $count
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
});

// Test route to verify form submission
Route::post('/test-employee', function(\Illuminate\Http\Request $request) {
    \Log::info('Test Employee Route Hit:', $request->all());
    return response()->json([
        'success' => true,
        'message' => 'Test route working!',
        'data' => $request->all()
    ]);
});
