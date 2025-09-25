<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Student::with('subjects')->get());
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $student = Student::create($request->all());
    return response()->json($student, 201);
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with('subjects')->find($id);
        if(!$student){
            return response()->json(['message'=> 'Student Not Found'], 404);
        }
        return response()->json($student);
    }

    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $student = Student::find($id);
    if(!$student){
        return response()->json(['message'=> 'Student Not Found'], 404);
    }
    $student->update($request->all());
    return response()->json($student);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        if(!$student){
            return response()->json(['message'=> 'Student Not Found'], 404);
        }
        $student->delete();
        return response()->json(data: ['message'=> 'Student Deleted Succesfully']);
    } 
}
