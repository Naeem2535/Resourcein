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
        $data = $request->validate([
          'name' => 'required|string|max:255',
          'department' => 'nullable|string|max:255',
          'email' => 'required|email|unique:users,email',
          'phone' => 'nullable|string|max:255',
          'address' => 'nullable|string|max:255',
          'shifting_time' => 'nullable|string|max:255',
        ]);
        $data['password'] = Hash::make('employee123');
        $employee = User::create($data);
        return response()->json(['employee' => $employee]);
    }
}
