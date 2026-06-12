<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Http\Requests\SubjectRequest;
use App\Models\ClassModel;
use App\Models\Teacher;

class SubjectController extends Controller
{
    public function index()
    {
        $search = request('search');

        if ($search) {
            $subjects = Subject::orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('code', 'like', '%' . $search . '%')
                ->orWhereHas('teachers', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('classes', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->get();
        } else {
            $subjects = Subject::all();
        }
        return view('subjects.index', compact('subjects'));
    }
    
    public function create()
    {
        $classes = ClassModel::all();
        $teachers = Teacher::all();
        return view('subjects.create', compact('classes', 'teachers'));
    }

    public function store(SubjectRequest $request)
    {
        $subject = Subject::create($request->validated());

        $subject->classes()->sync($request->class_ids ?? []);
        $subject->teachers()->sync($request->teacher_ids ?? []);

        return redirect('/subjects');
    }

    public function edit($id)
    {

        $subject = Subject::findOrFail($id);
        $classes = ClassModel::all(); // needed for dropdown
        $teachers = Teacher::all(); // needed for dropdown

        return view('subjects.edit', compact('subject', 'classes', 'teachers'));
    }

    public function update(SubjectRequest $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $subject->update($request->validated());
        $subject->classes()->sync($request->class_ids ?? []);
        $subject->teachers()->sync($request->teacher_ids ?? []);
        return redirect('/subjects');
    }
    public function delete($id)
    {
        Subject::findorFail($id)->delete();
        return redirect('/subjects');
    }
}
