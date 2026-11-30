<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\Routing\Annotation\Route;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        
    public function index()
    {
        
        
        //$title ="Student list";
        $data['Students'] = Student::all();
        $data['title'] = "Student list";

        //dd($data);

        //return view('student.index', compact('title'));
        return view('student.index', $data);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = new student;
        $student->create ([
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
        ]);
        return Redirect('/students');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student,$id)
    {
        
        $data = $student->find($id);
        //dd($data);
        return view('student.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student, $id)
    {
        $std = $student->find($id);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
        ];
        $std->update($data);
        return Redirect('/students');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student, Request $request,$id)
    {
        //dd($id);
        $student = Student::find($id);
        $student ->delete();
        return redirect('/students');
    }
}
