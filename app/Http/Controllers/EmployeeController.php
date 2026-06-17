<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index() 
    {
        $employees = DB::table('employees')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->select(
                'employees.id',                
                'employees.first_name',
                'employees.last_name',
                'employees.email',
                'employees.department_id',     
                'departments.name as department_name'
            )
            ->get();

        $departments = DB::table('departments')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'department_id' => 'required|exists:departments,id'
        ], [
            'first_name.required' => 'The first name field is required.',
            'last_name.required' => 'The last name field is required.',
            'email.required' => 'The email address field is required.',
            'email.unique' => 'This email address is already assigned to another employee.',
            'department_id.required' => 'Please select a department.'
        ]);

        $employeeId = DB::table('employees')->insertGetId([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $department = DB::table('departments')->where('id', $request->department_id)->first();

        return response()->json([
            'success' => true,
            'message' => 'Employee added successfully!',
            'employee' => [
                'id' => $employeeId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'department_name' => $department->name
            ]
        ]);
    }

    public function show($id) 
    {
        $employee = DB::table('employees')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->select('employees.*', 'departments.name as department_name')
            ->where('employees.id', $id)
            ->first();

        return response()->json($employee);
    }

    public function update(Request $request, $id) 
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id, 
            'department_id' => 'required|exists:departments,id'
        ], [
            'first_name.required' => 'The first name field is required.',
            'last_name.required' => 'The last name field is required.',
            'email.required' => 'The email address field is required.',
            'email.unique' => 'This email address is already assigned to another employee.',
            'department_id.required' => 'Please select a department.'
        ]);

        DB::table('employees')->where('id', $id)->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'department_id' => $request->department_id,
            'updated_at' => now()
        ]);

        $department = DB::table('departments')->where('id', $request->department_id)->first();

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully!',
            'employee' => [
                'id' => $id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'department_id' => $request->department_id,
                'department_name' => $department->name
            ]
        ]);
    }

    public function destroy($id) 
    {
        $deleted = DB::table('employees')->where('id', $id)->delete();
        
        if ($deleted) {
            return response()->json(['success' => true, 'message' => 'Employee deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Failed to delete.'], 400);
    }
}
