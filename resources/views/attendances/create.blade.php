@extends('layouts.app')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Mark Attendance</h1>

        @can('attendance.view')
            <a href="/attendances" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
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
            You are not assigned to any class yet. An admin must add you to a class schedule first.
        </div>
    @endif

    {{-- Step 1: Choose class and date (GET) --}}
    <form method="GET" action="/attendances/create" class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-lg font-semibold mb-4 text-gray-700">Select class and date</h2>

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
                @error('class_id')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Date</label>
                <input type="date" name="date" required value="{{ old('date', $date ?? now()->toDateString()) }}"
                    class="border p-2 rounded">
                @error('attendance_date')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">
                Load Students
            </button>
        </div>
    </form>

    {{-- Step 2: Mark each student (POST) --}}
    @if (isset($students) && $students->count())
        <form method="POST" action="/attendances/store" class="bg-white p-6 rounded-lg shadow">
            @csrf

            <input type="hidden" name="class_id" value="{{ $classId }}">
            <input type="hidden" name="attendance_date" value="{{ $date }}">

            <h2 class="text-lg font-semibold mb-4 text-gray-700">
                Students — {{ $date }}
            </h2>

            <div class="rounded-lg border">
                <table class="w-full text-left">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="p-3">#</th>
                            <th class="p-3">Student Name</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            @php
                                $current = old('attendance.' . $student->id, $existing[$student->id] ?? 'Present');
                            @endphp
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3">{{ $loop->iteration }}</td>
                                <td class="p-3 font-medium">{{ $student->name }}</td>
                                <td class="p-3">
                                    <div class="flex flex-wrap gap-4">
                                        <label class="inline-flex items-center gap-1 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Present"
                                                @checked($current === 'Present') required>
                                            <span class="text-green-700">Present</span>
                                        </label>
                                        <label class="inline-flex items-center gap-1 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Absent"
                                                @checked($current === 'Absent')>
                                            <span class="text-red-700">Absent</span>
                                        </label>
                                        <label class="inline-flex items-center gap-1 cursor-pointer">
                                            <input type="radio" name="attendance[{{ $student->id }}]" value="Late"
                                                @checked($current === 'Late')>
                                            <span class="text-yellow-700">Late</span>
                                        </label>
                                    </div>
                                    @error('attendance' . $student->id)
                                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @error('attendance')
                <div class="text-red-600 mt-2">{{ $message }}</div>
            @enderror

            <button type="submit" class="mt-6 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 cursor-pointer">
                Save Attendance
            </button>
        </form>
    @elseif(isset($classId) && $classId)
        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
            No students in this class.
        </div>
    @else
        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
            Select a class and date, then click <strong>Load Students</strong>.
        </div>
    @endif

@endsection
