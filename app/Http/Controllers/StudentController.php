<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use App\Http\Requests\StudentRequest;

class StudentController extends Controller
{
    public function index()
    {
        $search  = request('search');
        $classId = request('class_id');
        $classes = ClassModel::all();

        $students = Student::with('classes')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($classId, fn($q) => $q->whereHas('classes', fn($q) => $q->where('classes.id', $classId)))
            ->get();

        return view('students.index', compact('students', 'classes', 'search', 'classId'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('students.create', compact('classes'));
    }

    public function store(StudentRequest $request)
    {
        $student = Student::create($request->safe()->except('class_ids'));
        $student->classes()->sync($request->class_ids ?? []);

        return redirect('/students');
    }

    public function edit($id)
    {
        $student = Student::with('classes')->findOrFail($id);
        $classes = ClassModel::all();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(StudentRequest $request, int $id)
    {
        $student = Student::findOrFail($id);

        $student->update($request->safe()->except('class_ids'));
        $student->classes()->sync($request->class_ids ?? []);

        return redirect('/students');
    }

    public function delete($id)
    {
        Student::findOrFail($id)->delete();

        return redirect('/students');
    }
}
