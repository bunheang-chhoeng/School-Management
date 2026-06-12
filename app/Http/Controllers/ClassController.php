<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Http\Requests\ClassRequest;

class ClassController extends Controller
{
    public function index()
    {
        $search = request('search');

        if ($search) {
            $classes = ClassModel::orwhere('name', 'like', '%' . $search . '%')
                ->orWhere('grade_level', 'like', '%' . $search . '%')
                ->get();
        } else {
            $classes = ClassModel::all();
        }

        return view('classes.index', compact('classes'));
    }

    public function show($id)
    {
        $class = ClassModel::with([
            'schedules.subject',
            'schedules.teacher',
        ])->findOrFail($id);

        return view('classes.show', compact('class'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(ClassRequest $request)
    {
        ClassModel::create($request->validated());
        return redirect('/classes');
    }

    public function edit($id)
    {
        $classes = ClassModel::findOrFail($id);
        return view('classes.edit', compact('classes'));
    }

    public function update(ClassRequest $request, $id)
    {
        $classes = ClassModel::findOrFail($id);
        $classes->update($request->validated());

        return redirect('/classes');
    }

    public function delete($id)
    {
        $class = ClassModel::findOrFail($id);
        $class->delete(); // soft delete

        return redirect('/classes');
    }
}
