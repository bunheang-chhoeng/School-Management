@extends('layouts.app')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Enter Student Scores</h1>

        @can('view scores')
            <a href="/scores" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                View Records
            </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if ($classes->isEmpty() && auth()->user()->hasRole('teacher'))
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded-lg mb-6">
            You are not assigned to any class yet. Please contact admin.
        </div>
    @endif

    {{-- STEP 1: SELECT CLASS / SUBJECT / DATE --}}
    <form method="GET" action="/scores/create" class="bg-white p-6 rounded-lg shadow mb-6">

        <h2 class="text-lg font-semibold mb-4 text-gray-700">
            Select Class, Subject & Exam Info
        </h2>

        <div class="flex flex-wrap gap-4 items-end">

            <div>
                <label class="block text-sm text-gray-600 mb-1">Class</label>
                <select name="class_id" required class="border p-2 rounded min-w-[200px]">
                    <option value="">Select Class</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" @selected(old('class_id', $classId ?? '') == $class->id)>
                            {{ $class->name }} ({{ $class->grade_level }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Subject</label>
                <select name="subject_id" required class="border p-2 rounded min-w-[180px]">
                    <option value="">Select Subject</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id', request('subject_id')) == $subject->id)>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Exam Type</label>
                <select name="exam_type" required class="border p-2 rounded min-w-[180px]">
                    <option value="">Select</option>
                    <option value="quiz" @selected(request('exam_type') == 'quiz')>Quiz</option>
                    <option value="midterm" @selected(request('exam_type') == 'midterm')>Midterm</option>
                    <option value="final" @selected(request('exam_type') == 'final')>Final</option>
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Date</label>
                <input type="date" name="exam_date" required
                    value="{{ old('exam_date', request('exam_date', now()->toDateString())) }}" class="border p-2 rounded">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">
                Load Students
            </button>

        </div>
    </form>

    {{-- STEP 2: ENTER SCORES --}}
    @if (isset($students) && $students->count())
        <form method="POST" action="/scores/store" class="bg-white p-6 rounded-lg shadow">
            @csrf

            <input type="hidden" name="class_id" value="{{ $classId }}">
            <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
            <input type="hidden" name="exam_type" value="{{ request('exam_type') }}">
            <input type="hidden" name="exam_date" value="{{ $date ?? now()->toDateString() }}">

            <h2 class="text-lg font-semibold mb-4 text-gray-700">
                Enter Scores — {{ request('exam_type') }} ({{ $date ?? now()->toDateString() }})
            </h2>

            <div class="rounded-lg border overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="p-3">#</th>
                            <th class="p-3">Student Name</th>
                            <th class="p-3">Score (0 - 100)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($students as $student)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ $loop->iteration }}</td>
                                <td class="p-3 font-medium">{{ $student->name }}</td>
                                <td class="p-3">
                                    <input type="number"
                                    name="scores[{{ $student->id }}]"
                                    min="0"
                                    max="100"
                                    value="{{ old('scores.' . $student->id, $existingScores[$student->id] ?? '') }}"
                                    class="w-64 border p-2 rounded"
                                    placeholder="0-100">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="mt-6 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 cursor-pointer">
                Save Scores
            </button>
        </form>
    @elseif(isset($classId) && $classId)
        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
            No students found in this class.
        </div>
    @else
        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
            Select class, subject, exam type and click <strong>Load Students</strong>.
        </div>
    @endif

@endsection
