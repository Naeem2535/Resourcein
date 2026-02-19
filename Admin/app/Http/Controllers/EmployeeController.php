<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     */
    public function index()
    {
        // Get all users/employees from database using DB::table to ensure we get all data
        try {
            $employees = DB::table('users')
                ->orderBy('id', 'desc')
                ->get()
                ->map(function($user) {
                    // Convert stdClass to array for easier access in view
                    // Database columns: department, role_title, phone_number, shift_hours, profile_picture
                    return (object) [
                        'id' => $user->id,
                        'name' => $user->name ?? null,
                        'email' => $user->email ?? null,
                        'phone' => $user->phone_number ?? null,
                        'phone_number' => $user->phone_number ?? null,
                        'department' => $user->department ?? null,
                        'role_title' => $user->role_title ?? null,
                        'shift_hours' => $user->shift_hours ?? null,
                        'profile_pic' => $user->profile_picture ?? null,
                        'profile_picture' => $user->profile_picture ?? null,
                    ];
                });
        } catch (\Exception $e) {
            \Log::error('Error fetching employees: ' . $e->getMessage());
            $employees = collect([]);
        }
        
        // Debug: Log employee count and data
        \Log::info('Total employees in index: ' . $employees->count());
        if ($employees->count() > 0) {
            \Log::info('First employee: ' . $employees->first()->name);
            \Log::info('All employees: ', $employees->pluck('name')->toArray());
        }
        
        // Get roles, if table doesn't exist return empty collection
        try {
            $roles = Role::all();
        } catch (\Exception $e) {
            $roles = collect([]);
        }
        
        // Get departments
        try {
            $departments = Department::orderBy('name', 'asc')->get();
        } catch (\Exception $e) {
            $departments = collect([]);
        }
        
        // Pass employees to view - ensure it's always a collection
        $employees = $employees ?? collect([]);
        
        return view('admin.employees', [
            'employees' => $employees,
            'roles' => $roles,
            'departments' => $departments
        ]);
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(Request $request)
    {
        // Log incoming request
        \Log::info('Store request received', [
            'all_data' => $request->all(),
            'has_file' => $request->hasFile('profile_pic')
        ]);
        
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'nullable|string|max:20',
                'password' => 'required|string|min:8',
                'department' => 'nullable|string|max:255',
                'role_title' => 'nullable|string|max:255',
                'shifting_time' => 'nullable|string|max:255',
                'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            
            \Log::info('Validation passed', ['validated' => $validated]);

            // Handle profile picture upload
            if ($request->hasFile('profile_pic')) {
                $path = $request->file('profile_pic')->store('profiles', 'public');
                $validated['profile_pic'] = 'storage/' . $path;
            }

            // Hash password
            $validated['password'] = bcrypt($validated['password']);

            // DIRECT FIX: Use DB::table to ensure data saves to database
            // Database columns: department, role_title, phone_number, shift_hours, profile_picture
            // Form fields: department, role_title, phone, shifting_time, profile_pic
            
            $insertData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'department' => $validated['department'] ?? null,
                'role_title' => $validated['role_title'] ?? null,
                'phone_number' => $validated['phone'] ?? null,
                'shift_hours' => $validated['shifting_time'] ?? null,
                'created_at' => now(),
                // Note: updated_at column doesn't exist in database, so removed
            ];
            
            // Add profile_picture if uploaded
            if (isset($validated['profile_pic'])) {
                $insertData['profile_picture'] = $validated['profile_pic'];
            }

            // Log employee data before creating
            \Log::info('Creating employee with data:', $insertData);
            
            try {
                // Use DB::table to directly insert - this will definitely work
                $employeeId = DB::table('users')->insertGetId($insertData);
                
                // Log for debugging
                \Log::info('Employee created successfully', [
                    'employee_id' => $employeeId, 
                    'name' => $insertData['name'],
                    'email' => $insertData['email']
                ]);
                
                // Redirect back to employees list page
                return redirect()->route('admin.employees')->with('success', 'Employee created successfully');
            } catch (\Illuminate\Database\QueryException $dbException) {
                \Log::error('Database error creating employee: ' . $dbException->getMessage(), [
                    'sql' => $dbException->getSql(),
                    'bindings' => $dbException->getBindings(),
                    'trace' => $dbException->getTraceAsString()
                ]);
                return redirect()->back()
                    ->with('error', 'Database error: ' . $dbException->getMessage())
                    ->withInput();
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', ['errors' => $e->errors()]);
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Error creating employee: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Error creating employee: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get employee data by ID (for API calls)
     */
    /**
     * Get employees list for payslip sidebar (JSON API)
     */
    public function getPayslipUsers()
    {
        try {
            \Log::info('getPayslipUsers called');
            
            $employees = DB::table('users')
                ->select('id', 'name', 'email', 'department', 'role_title')
                ->whereNotNull('name')
                ->where('name', '!=', '')
                ->orderBy('name', 'asc')
                ->get();
            
            \Log::info('Employees fetched from DB:', ['count' => $employees->count()]);
            
            $employeesArray = $employees->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name ?? 'Unknown',
                    'email' => $user->email ?? '',
                    'department' => $user->department ?? '',
                    'role_title' => $user->role_title ?? '',
                ];
            })->values()->toArray();
            
            \Log::info('Employees array prepared:', ['count' => count($employeesArray)]);
            
            return response()->json([
                'success' => true,
                'employees' => $employeesArray,
                'count' => count($employeesArray)
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Exception $e) {
            \Log::error('Error fetching payslip users: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'employees' => [],
                'count' => 0
            ], 500);
        }
    }

    public function getData($id)
    {
        try {
            $employee = DB::table('users')
                ->where('id', $id)
                ->first();
            
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee not found'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'employee' => [
                    'id' => $employee->id,
                    'name' => $employee->name ?? null,
                    'email' => $employee->email ?? null,
                    'phone_number' => $employee->phone_number ?? null,
                    'department' => $employee->department ?? null,
                    'role_title' => $employee->role_title ?? null,
                    'shift_hours' => $employee->shift_hours ?? null,
                    'profile_picture' => $employee->profile_picture ?? null,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching employee data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching employee data'
            ], 500);
        }
    }

    /**
     * Update the specified employee in storage.
     */
public function update(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8',
            'department' => 'nullable|string|max:255',
            'role_title' => 'nullable|string|max:255',
            'shifting_time' => 'nullable|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_pic')) {
            // Delete old profile picture if exists
            if ($employee->profile_pic) {
                $oldPath = str_replace('storage/', '', $employee->profile_pic);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('profile_pic')->store('profiles', 'public');
            $validated['profile_pic'] = 'storage/' . $path;
        }

        // Hash password if provided
        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $employee->update($validated);

        // Redirect back to employees list page
        return redirect()->route('admin.employees')->with('success', 'Employee updated successfully');
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy($id)
    {
        $employee = User::findOrFail($id);

        // Delete profile picture if exists
        if ($employee->profile_pic) {
            $oldPath = str_replace('storage/', '', $employee->profile_pic);
            Storage::disk('public')->delete($oldPath);
        }

        $employee->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully'
        ]);
    }
}

