<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees.
     */
    public function index()
    {
        // Get all users/employees from database
        $employees = User::orderBy('id', 'desc')->get();
        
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
        
        // Pass employees to view - ensure it's always a collection
        $employees = $employees ?? collect([]);
        
        return view('admin.employees', [
            'employees' => $employees,
            'roles' => $roles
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

            $employee = User::create($validated);
            
            // Refresh employee to get all attributes
            $employee->refresh();
            
            // Log for debugging
            \Log::info('Employee created successfully', ['employee_id' => $employee->id, 'name' => $employee->name]);
            
            // Redirect back to employees list page
            return redirect()->route('admin.employees.index')->with('success', 'Employee created successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', ['errors' => $e->errors()]);
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Error creating employee: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Error creating employee: ' . $e->getMessage())
                ->withInput();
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
        return redirect()->route('admin.employees.index')->with('success', 'Employee updated successfully');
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

