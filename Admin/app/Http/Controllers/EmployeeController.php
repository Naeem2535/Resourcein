<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::orderByDesc('id')->get();
        return view('admin.employees', compact('employees'));
    }

    public function store(Request $request)
    {
        try {
            // Log incoming request
            \Log::info('Employee Store Request:', [
                'all_data' => $request->all(),
                'has_file' => $request->hasFile('pic'),
            ]);
            
            $data = $request->validate([
              'name' => 'required|string|max:255',
              'department' => 'nullable|string|max:255',
              'email' => 'required|email|unique:users,email',
              'phone' => 'nullable|string|max:255',
              'address' => 'nullable|string|max:255',
              'shifting_time' => 'nullable|string|max:255',
              'role_title' => 'nullable|string|max:255',
              'company_role' => 'nullable|string|max:255',
              'pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            
            \Log::info('Validation passed. Data:', $data);
            
            // Handle profile picture upload
            if ($request->hasFile('pic')) {
                $uploadPath = public_path('uploads/profiles');
                // Create directory if it doesn't exist
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                $image = $request->file('pic');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move($uploadPath, $imageName);
                $data['profile_pic'] = 'uploads/profiles/' . $imageName;
                \Log::info('Profile pic uploaded:', ['path' => $data['profile_pic']]);
            }
            
            $data['password'] = Hash::make('employee123');
            
            \Log::info('Creating employee with data:', $data);
            $employee = User::create($data);
            \Log::info('Employee created successfully:', ['id' => $employee->id, 'name' => $employee->name]);
            
            return response()->json([
                'success' => true,
                'message' => 'Employee registered successfully!',
                'employee' => $employee
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Employee store error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            \Log::info('Employee Update Request:', [
                'id' => $id,
                'all_data' => $request->all(),
                'has_file' => $request->hasFile('pic'),
            ]);
            
            $employee = User::findOrFail($id);
            
            $data = $request->validate([
              'name' => 'required|string|max:255',
              'department' => 'nullable|string|max:255',
              'email' => 'required|email|unique:users,email,' . $id,
              'phone' => 'nullable|string|max:255',
              'address' => 'nullable|string|max:255',
              'shifting_time' => 'nullable|string|max:255',
              'role_title' => 'nullable|string|max:255',
              'company_role' => 'nullable|string|max:255',
              'pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            
            \Log::info('Validation passed. Update data:', $data);
            
            // Handle profile picture upload
            if ($request->hasFile('pic')) {
                // Delete old image if exists
                if ($employee->profile_pic && file_exists(public_path($employee->profile_pic))) {
                    unlink(public_path($employee->profile_pic));
                }
                $uploadPath = public_path('uploads/profiles');
                // Create directory if it doesn't exist
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                $image = $request->file('pic');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move($uploadPath, $imageName);
                $data['profile_pic'] = 'uploads/profiles/' . $imageName;
                \Log::info('Profile pic updated:', ['path' => $data['profile_pic']]);
            }
            
            $employee->update($data);
            $employee->refresh(); // Refresh to get latest data
            
            \Log::info('Employee updated successfully:', ['id' => $employee->id, 'name' => $employee->name]);
            
            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully!',
                'employee' => $employee
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Employee update error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $employee = User::findOrFail($id);
        
        // Delete profile picture if exists
        if ($employee->profile_pic && file_exists(public_path($employee->profile_pic))) {
            unlink(public_path($employee->profile_pic));
        }
        
        $employee->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully!'
        ]);
    }
}
