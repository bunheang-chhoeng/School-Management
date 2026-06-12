<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Http\Requests\ScheduleRequest;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $schedules = Schedule::with([
    //         'class',
    //         'subject',
    //         'teacher',
    //     ])->get();

    //     return view('schedules.index', compact('schedules'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $classes = ClassModel::all();
        $selectedClass = null;
        $subjects = collect();
        $teachers = collect();

        $classId = $request->query('class') ?? $request->query('class_id') ?? old('class_id');
        if ($classId) {
            $selectedClass = ClassModel::findOrFail($classId);
            if ($selectedClass) {
                $subjects = $selectedClass->subjects()->with('teachers')->orderBy('name')->get();
            }
        }

        $subjectId = $request->subject_id ?? old('subject_id');
        if ($subjectId) {
            $subject = $subjects->firstWhere('id', (int) $subjectId)
                ?? Subject::with('teachers')->find($subjectId);

            if ($subject) {
                $teachers = $subject->teachers;
            }
        }

        return view('schedules.create', compact(
            'classes',
            'subjects',
            'selectedClass',
            'teachers'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScheduleRequest $request)
    {

        $validSlots = collect(Schedule::timeSlots())
            ->mapWithKeys(fn($slot) => [$slot['start'] . '|' . $slot['end'] => $slot]);

        if (! $validSlots->has($request->time_slot)) {
            return back()
                ->withInput()
                ->withErrors(['time_slot' => 'Please select a valid time slot.']);
        }

        [$startTime, $endTime] = explode('|', $request->time_slot);

        $subject = Subject::with('teachers')->findOrFail($request->subject_id);
        $teacher = $subject->teachers->firstWhere('id', (int) $request->teacher_id);

        if (! $teacher) {
            return back()
                ->withInput()
                ->withErrors(['teacher_id' => 'The selected teacher is not assigned to this subject.']);
        }

        if ($this->hasDuplicateSlot($request->class_id, $request->day, $startTime, $endTime)) {
            return back()
                ->withInput()
                ->withErrors(['time_slot' => 'This class already has a schedule for that day and time slot.']);
        }

        $schedule = Schedule::create([
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'teacher_id' => $teacher->id,
            'day' => $request->day,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return redirect('/classes/' . $schedule->class_id);
    }

    public function show($id)
    {
        $class = ClassModel::with([
            'schedules.subject',
            'schedules.teacher',
        ])->findOrFail($id);

        return view('classes.show', compact('class'));
    }

    public function edit(Request $request, $id)
    {
        $schedule = Schedule::with(['class', 'subject', 'teacher'])->findOrFail($id);
        $selectedClass = $schedule->class;
        $subjects = $selectedClass->subjects()->with('teachers')->orderBy('name')->get();
        $teachers = collect();

        $subjectId = $request->subject_id ?? old('subject_id', $schedule->subject_id);
        if ($subjectId) {
            $subject = $subjects->firstWhere('id', (int) $subjectId)
                ?? Subject::with('teachers')->find($subjectId);

            if ($subject) {
                $teachers = $subject->teachers;
            }
        }

        return view('schedules.edit', compact(
            'schedule',
            'selectedClass',
            'subjects',
            'teachers'
        ));
    }

    public function update(ScheduleRequest $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $validSlots = collect(Schedule::timeSlots())
            ->mapWithKeys(fn($slot) => [$slot['start'] . '|' . $slot['end'] => $slot]);

        if (! $validSlots->has($request->time_slot)) {
            return back()
                ->withInput()
                ->withErrors(['time_slot' => 'Please select a valid time slot.']);
        }

        [$startTime, $endTime] = explode('|', $request->time_slot);

        $subject = Subject::with('teachers')->findOrFail($request->subject_id);
        $teacher = $subject->teachers->firstWhere('id', (int) $request->teacher_id);

        if (! $teacher) {
            return back()
                ->withInput()
                ->withErrors(['teacher_id' => 'The selected teacher is not assigned to this subject.']);
        }

        if ($this->hasDuplicateSlot($request->class_id, $request->day, $startTime, $endTime, $schedule->id)) {
            return back()
                ->withInput()
                ->withErrors(['time_slot' => 'This class already has a schedule for that day and time slot.']);
        }

        $schedule->update([
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'teacher_id' => $teacher->id,
            'day' => $request->day,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        return redirect('/classes/' . $schedule->class_id);
    }

    public function delete($id)
    {
        $schedule = Schedule::findOrFail($id);
        $classId = $schedule->class_id;
        $schedule->delete();

        return redirect('/classes/' . $classId);
    }

    private function hasDuplicateSlot(int $classId, string $day, string $startTime, string $endTime, ?int $exceptId = null): bool
    {
        $query = Schedule::where('class_id', $classId)
            ->where('day', $day)
            ->where('start_time', $startTime)
            ->where('end_time', $endTime);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->exists();
    }
}
