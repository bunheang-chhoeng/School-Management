<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Requests\ParentRequest;

class ParentModelController extends Controller
{
    public function index()
{
    $search = request('search');

    $parents = ParentModel::with('student')
        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('student', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        })
        ->get();

        return view('parents.index',compact('parents'));
}


    public function create()
    {
        $students = Student::all();
        return view('parents.create', compact('students'));
    }

    public function store(ParentRequest $request)
    {
        ParentModel::create($request->validated());
        return redirect('/parents')->with('success', 'Parent added successfully');
    }

    public function edit($id)
    {
        $parent = ParentModel::with('student')->findOrFail($id);
        $students = Student::all();
        return view('parents.edit', compact('parent', 'students'));
    }

    public function update(ParentRequest $request, $id)
    {
        $parent = ParentModel::findOrFail($id);
        $parent->update($request->validated());
        return redirect('/parents')->with('success', 'Parent updated successfully');
    }

    public function delete($id)
    {
        ParentModel::findOrFail($id)->delete();
        return redirect('/parents')->with('success', 'Parent deleted successfully');
    }
}
