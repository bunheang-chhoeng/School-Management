@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Score Records</h1>

    @can('create scores')
        <a href="/scores/create"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Scores
        </a>
    @endcan
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

{{-- FILTER --}}
<form method="GET" action="/scores" class="mb-6">
    <div class="flex flex-wrap gap-2 items-end">

        <div>
            <label class="block text-sm text-gray-600 mb-1">Class</label>
            <select name="class_id" class="border p-2 rounded min-w-[180px]">
                <option value="">All Classes</option>
                @foreach($classes ?? [] as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                        {{ $class->name }} ({{ $class->grade_level }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Exam Type</label>
            <select name="exam_type" class="border p-2 rounded min-w-[160px]">
                <option value="">All</option>
                <option value="quiz" @selected(request('exam_type') == 'quiz')>Quiz</option>
                <option value="midterm" @selected(request('exam_type') == 'midterm')>Midterm</option>
                <option value="final" @selected(request('exam_type') == 'final')>Final</option>
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-600 mb-1">Date</label>
            <input type="date" name="exam_date"
                   value="{{ request('exam_date') }}"
                   class="border p-2 rounded">
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Filter
        </button>

        @if(request()->hasAny(['class_id', 'exam_type', 'exam_date']))
            <a href="/scores"
               class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Clear
            </a>
        @endif

    </div>
</form>

{{-- TABLE --}}
<div class="bg-white shadow rounded-lg overflow-hidden mb-10">
    <table class="w-full text-left">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Student</th>
                <th class="p-3">Class</th>
                <th class="p-3">Subject</th>
                <th class="p-3">Exam Type</th>
                <th class="p-3">Score</th>
                <th class="p-3">Date</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse($scores as $score)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $score->student->name ?? '—' }}</td>
                <td class="p-3">{{ $score->class->name ?? '—' }}</td>
                <td class="p-3">{{ $score->subject->name ?? '—' }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-sm bg-gray-100">
                        {{ ucfirst($score->exam_type) }}
                    </span>
                </td>

                <td class="p-3 font-bold">
                    {{ $score->score }}
                </td>

                <td class="p-3">{{ $score->exam_date }}</td>

                <td class="p-3 space-x-2">
                    <a href="/scores/edit/{{ $score->id }}"
                       class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                        Edit
                    </a>

                    <a href="/scores/delete/{{ $score->id }}"
                       onclick="return confirm('Are you sure?')"
                       class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Delete
                    </a>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="8" class="p-4 text-center text-gray-500">
                    No score records found.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
