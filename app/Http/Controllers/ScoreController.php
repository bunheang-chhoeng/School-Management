<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScoreRequest;
use App\Models\Score;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Student;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index()
    {
        $classes = ClassModel::all();
        $subjects = Subject::all();
        $students = Student::all();

        $classId   = request('class_id');
        $subjectId = request('subject_id');
        $examType  = request('exam_type');
        $examDate  = request('exam_date');

        $scores = Score::with(['student', 'class', 'subject'])
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->when($subjectId, fn($q) => $q->where('subject_id', $subjectId))
            ->when($examType, fn($q) => $q->where('exam_type', $examType))
            ->when($examDate, fn($q) => $q->where('exam_date', $examDate))
            ->latest()
            ->get();

        return view('scores.index', compact('scores', 'classes', 'subjects', 'classId', 'students','examType'));
    }

    public function create(Request $request)
{
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        $classes = ClassModel::all();
        $subjects = Subject::all();
    } else {
        $teacher = $user->teacher;
        $classes = $teacher->classes;
        $subjects = $teacher->subjects; 
    }

    $classId   = $request->class_id;
    $subjectId = $request->subject_id;
    $examType  = $request->exam_type;
    $examDate  = $request->exam_date;

    $students = null;
    $existingScores = collect();

    if ($classId && $subjectId && $examType && $examDate) {
        $students = Student::whereHas('classes', function ($q) use ($classId) {
            $q->where('classes.id', $classId);
        })->get();

        $existingScores = Score::where('class_id', $classId,)
            ->where('subject_id', $subjectId)
            ->where('exam_type', $examType)
            ->where('exam_date', $examDate)
            ->pluck('score', 'student_id');
    }

    return view('scores.create', compact('classes', 'subjects', 'classId', 'students', 'existingScores'));
}
    public function store(ScoreRequest $request)
    {
        foreach ($request->scores as $studentId => $value) {
            Score::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'class_id'   => $request->class_id,
                    'subject_id' => $request->subject_id,
                    'exam_type'  => $request->exam_type,
                    'exam_date'  => $request->exam_date,
                ],
                ['score' => $value]
            );
        }

        return redirect('/scores/create')->with('success', 'Scores saved successfully');
    }

    public function update(ScoreRequest $request, $id)
    {
        $score = Score::findOrFail($id);

        foreach ($request->scores as $studentId => $value) {
            Score::updateOrCreate(
                [
                    'student_id'  => $studentId,
                    'class_id'    => $score->class_id,
                    'subject_id'  => $score->subject_id,
                    'exam_type'   => $score->exam_type,
                    'exam_date'   => $score->exam_date,
                ],
                ['score' => $value]
            );
        }

        return redirect('/scores')->with('success', 'Scores updated successfully');
    }
    public function edit($id)
    {
        $score = Score::with(['studentClass', 'subject'])->findOrFail($id);

        $students = $score->studentClass->students;

        // key by student_id for easy lookup in the view
        $existingScores = Score::where('class_id', $score->class_id)
            ->where('subject_id', $score->subject_id)
            ->where('exam_type', $score->exam_type)
            ->where('exam_date', $score->exam_date)
            ->pluck('score', 'student_id');

        return view('scores.edit', compact('score', 'students', 'existingScores'));
    }

    public function delete($id)
    {
        $score = Score::findOrFail($id);
        $score->delete();
        return redirect('/scores')->with('success', 'Score deleted successfully');
    }
}
