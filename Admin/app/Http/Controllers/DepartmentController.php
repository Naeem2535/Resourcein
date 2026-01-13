<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Get all departments
     */
    public function index()
    {
        $departments = Department::orderBy('name', 'asc')->get();
        return response()->json($departments);
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'code' => 'nullable|string|max:255',
        ]);

        $department = Department::create([
            'name' => $validated['department_name'],
            'description' => $validated['description'] ?? null,
            'code' => $validated['code'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department created successfully',
            'department' => $department
        ]);
    }
}
