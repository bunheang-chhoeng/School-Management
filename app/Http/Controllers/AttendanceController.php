<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Http\Requests\AttendanceRequest;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {

        $classes = $this->allowedClassesQuery()->get();
        $allowedClassIds = $classes->pluck('id');

        $attendances = Attendance::with(['student', 'class'])
            ->when(! $this->isAdmin(), function ($query) use ($allowedClassIds) {
                if ($allowedClassIds->isEmpty()) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->whereIn('class_id', $allowedClassIds);
                }
            })
            ->when(request('class_id'), function ($query) {
                $classId = (int) request('class_id');
                $this->authorizeClassAccess($classId);
                $query->where('class_id', $classId);
            })
            ->when(request('date'), fn($q) => $q->whereDate('attendance_date', request('date')))
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->latest('attendance_date')
            ->get();

        return view('attendances.index', compact('attendances', 'classes'));
    }

    public function create()
    {
        abort_if(
            auth()->user()->hasRole('admin'),
            403,
            'Admins are not allowed to access this page.'
        );

        $classes = $this->allowedClassesQuery()->get();
        $classId = request('class_id');
        $date = request('date', now()->toDateString());
        $students = collect();
        $existing = [];

        if ($classId) {
            $this->authorizeClassAccess((int) $classId);

            $students = Student::orderBy('name', 'asc')
                ->whereHas('classes', fn($q) => $q->where('classes.id', $classId))
                ->get();
            $existing = Attendance::orderBy('student_id', 'asc')
                ->where('class_id', $classId)
                ->whereDate('attendance_date', $date)
                ->pluck('status', 'student_id')
                ->toArray();
        }

        return view('attendances.create', compact(
            'classes',
            'students',
            'classId',
            'date',
            'existing'
        ));
    }

    public function store(AttendanceRequest $request)
    {
        $validated = $request->validated();
        $this->authorizeClassAccess((int) $validated['class_id']);

        $validStudentIds = Student::orderBy('name', 'asc')
            ->whereHas('classes', fn($q) => $q->where('classes.id', $validated['class_id']))
            ->pluck('id');

        foreach ($validated['attendance'] as $studentId => $status) {
            if (! $validStudentIds->contains($studentId)) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'class_id' => $validated['class_id'],
                    'student_id' => $studentId,
                    'attendance_date' => $validated['attendance_date'],
                ],
                ['status' => $status]
            );
        }

        return redirect('/attendances/create?class_id=' . $validated['class_id'] . '&date=' . $validated['attendance_date'])
            ->with('success', 'Attendance saved successfully.');
    }

    public function edit($id)
    {
        $attendance = Attendance::with(['student', 'class'])->findOrFail($id);
        $this->authorizeAttendanceAccess($attendance);

        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);
        $this->authorizeAttendanceAccess($attendance);

        $request->validate([
            'status' => ['required', 'in:Present,Absent,Late'],
        ]);

        $attendance->update([
            'status' => $request->status,
        ]);

        return redirect('/attendances')->with('success', 'Attendance updated successfully.');
    }

    public function delete($id)
    {
        $attendance = Attendance::findOrFail($id);
        $this->authorizeAttendanceAccess($attendance);
        $attendance->delete();

        return redirect('/attendances')->with('success', 'Attendance deleted successfully.');
    }

    private function isAdmin(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    private function currentTeacher(): ?Teacher
    {
        return Teacher::where('user_id', auth()->id())->first();
    }

    private function allowedClassesQuery()
    {
        if ($this->isAdmin()) {
            return ClassModel::orderBy('name', 'asc');
        }

        $teacher = $this->currentTeacher();
        if (! $teacher) {
            return ClassModel::whereRaw('1 = 0');
        }

        $classIds = Schedule::where('teacher_id', $teacher->id)
            ->distinct()
            ->pluck('class_id');

        return ClassModel::whereIn('id', $classIds)->orderBy('name', 'asc');
    }

    private function canAccessClass(int $classId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $teacher = $this->currentTeacher();
        if (! $teacher) {
            return false;
        }

        return Schedule::where('teacher_id', $teacher->id)
            ->where('class_id', $classId)
            ->exists();
    }

    private function authorizeClassAccess(int $classId): void
    {
        if (! $this->canAccessClass($classId)) {
            abort(403, 'You are not assigned to this class.');
        }
    }

    private function authorizeAttendanceAccess(Attendance $attendance): void
    {
        $this->authorizeClassAccess((int) $attendance->class_id);
    }
}
