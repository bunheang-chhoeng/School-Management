@extends('layouts.app')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Student Scores</h1>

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

    {{-- EXAM INFO (read-only) --}}
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-lg font-semibold mb-4 text-gray-700">Exam Info</h2>
        <div class="flex flex-wrap gap-6 text-sm text-gray-600">
            <div><span class="font-medium text-gray-700">Class:</span> {{ $score->studentClass->name ?? '—' }} ({{ $score->studentClass->grade_level ?? '' }})</div>
            <div><span class="font-medium text-gray-700">Subject:</span> {{ $score->subject->name ?? '—' }}</div>
            <div><span class="font-medium text-gray-700">Exam Type:</span> {{ ucfirst($score->exam_type) }}</div>
            <div><span class="font-medium text-gray-700">Date:</span> {{ $score->exam_date }}</div>
        </div>
    </div>

    {{-- EDIT SCORES --}}
    <form method="POST" action="/scores/update/{{ $score->id }}" class="bg-white p-6 rounded-lg shadow">
        @csrf
        <input type="hidden" name="class_id" value="{{ $score->class_id }}">
        <input type="hidden" name="subject_id" value="{{ $score->subject_id }}">
        <input type="hidden" name="exam_type" value="{{ $score->exam_type }}">
        <input type="hidden" name="exam_date" value="{{ $score->exam_date }}">

        <h2 class="text-lg font-semibold mb-4 text-gray-700">
            Edit Scores — {{ ucfirst($score->exam_type) }} ({{ $score->exam_date }})
        </h2>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
            Update Scores
        </button>
    </form>

@endsection
