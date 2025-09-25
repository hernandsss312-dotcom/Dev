<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Subject::with('students')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $subject = Subject::create($request->all());
    return response()->json($subject, 201);
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subject = Subject::with('students')->find($id);
        if(!$subject){
            return response()->json(['message'=> 'Subject Not Found'], 404);
        }
        return response()->json($subject);
    }

    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $subject = Subject::find($id);
    if(!$subject){
        return response()->json(['message'=> 'Subject Not Found'], 404);
    }
    $subject->update($request->all());
    return response()->json($subject);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subject = Subject::find($id);
        if(!$subject){
            return response()->json(['message'=> 'Subject Not Found'], 404);
        }
        $subject->delete();
        return response()->json(data: ['message'=> 'Subject Deleted Succesfully']);
    } 
}
