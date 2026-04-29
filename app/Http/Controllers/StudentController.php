<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        $student = Student::create([
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'email' => $request->email      
        ]);

        return response()->json([
            'message' => 'Student created successfully',
            'data' => $student
        ]);
    }

     // READ ALL
    public function index()
    {
        return Student::all();
    }

    // READ ONE
    public function show(int $id)
    {
        return Student::find($id);
    }

    // UPDATE
    public function update(Request $request, int $id)
    {
        $student = Student::find($id);

        $student->update($request->all());

        return response()->json([
            'message' => 'Student updated',
            'data' => $student
        ]);
    }

    // DELETE
    public function destroy(int $id)
    {
        Student::destroy($id);

        return response()->json([
            'message' => 'Student deleted'
        ]);
    }


}