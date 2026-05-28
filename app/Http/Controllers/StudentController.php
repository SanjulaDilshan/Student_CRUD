<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StudentController extends Controller
{
    public function index()
    {
        $students = Schema::hasTable('students') ? Student::all() : collect();

        return view('index', compact('students'));
    }

    public function create()
    {
        return view('add');
    }

    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'course' => 'required',
    ]);

    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
    ]);

    return redirect()->route('students.index')
        ->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('index', ['students' => collect([$student])]);
    }

    public function edit(Student $student)
    {
        return view('edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}