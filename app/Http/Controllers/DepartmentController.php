<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    public function store(Request $request) 
    {
        $request->validate([
            'department_name' => 'required|unique:departments,name'
        ], [
            'department_name.unique' => 'This department is already exists.'
        ]);

        $id = DB::table('departments')->insertGetId([
            'name' => $request->department_name,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'New department created successfully!',
            'department' => [
                'id' => $id,
                'name' => $request->department_name
            ]
        ]);
    }

    public function destroy($id)
    {
        $department = DB::table('departments')->where('id', $id)->first();
        
        if (!$department) {
            return response()->json([
                'success' => false,
                'message' => 'Department not found.'
            ], 404);
        }

        DB::table('departments')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Department has been deleted successfully!'
        ]);
    }
}
