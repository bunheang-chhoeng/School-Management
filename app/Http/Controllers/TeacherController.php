<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Http\Requests\TeacherRequest;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Subject;

class TeacherController extends Controller
{
    public function mySchedule()
    {
        $teacher = Teacher::query()
            ->where('user_id', auth()->id())
            ->first();

        if (!$teacher) {
            return redirect()->back()->with('error', 'Teacher not found');
        }

        $schedules = Schedule::with(['class', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teachers.schedule', compact('schedules'));
    }


    public function index()
    {
        $search = request('search');

        if ($search) {
            $teachers = Teacher::orwhere('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('phone', 'like', '%' . $search . '%')
                ->get();
        } else {
            $teachers = Teacher::all();
        }
        return view('teachers.index', compact('teachers'));
    }
    public function create()
    {
        return view('teachers.create');
    }

    public function store(TeacherRequest $request)
    {
        // 1. Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password'), // default password
        ]);

        // 2. Assign role
        $user->assignRole('teacher');

        // 3. Create teacher profile
        Teacher::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'address' => $request->address,
            'email' => $request->email,
            'user_id' => $user->id,
        ]);

        return redirect('/teachers');
    }

    public function edit($id)
    {
        $teacher = Teacher::findorFail($id);
        return view('teachers.edit', compact('teacher'));
    }

    public function update(TeacherRequest $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->update($request->validated());

        // Sync user email if teacher has a linked user
        if ($teacher->user_id) {
            $user = User::findorFail($teacher->user_id);
            if ($user) {
                $user->update([
                    'name'  => $teacher->name,
                    'email' => $teacher->email,
                ]);
            }
        }

        return redirect('/teachers')->with('success', 'Teacher updated successfully');
    }
    public function delete($id)
    {
        Teacher::findorFail($id)->delete();
        return redirect('/teachers');
    }


    public function teachers($id)
    {
        $subject = Subject::with('teachers')->findOrFail($id);

        return response()->json($subject->teachers);
    }
}
