@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Edit Attendance</h1>

    <a href="/attendances"
       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
        Back to Records
    </a>
</div>

<form method="POST" action="/attendances/update/{{ $attendance->id }}"
      class="bg-white p-6 rounded-lg shadow space-y-4 max-w-lg">

    @csrf

    {{-- Read-only info --}}
    <div>
        <label class="block text-sm text-gray-600 mb-1">Student</label>
        <p class="border p-2 rounded bg-gray-50">
            {{ $attendance->student?->name ?? '—' }}
        </p>
    </div>

    <div>
        <label class="block text-sm text-gray-600 mb-1">Class</label>
        <p class="border p-2 rounded bg-gray-50">
            {{ $attendance->class?->name ?? '—' }}
            @if($attendance->class?->grade_level)
                ({{ $attendance->class->grade_level }})
            @endif
        </p>
    </div>

    <div>
        <label class="block text-sm text-gray-600 mb-1">Date</label>
        <p class="border p-2 rounded bg-gray-50">
            {{ $attendance->attendance_date }}
        </p>
    </div>

    {{-- Editable status --}}
    <div>
        <label class="block text-sm text-gray-600 mb-1">Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="Present" @selected(old('status', $attendance->status) === 'Present')>Present</option>
            <option value="Absent" @selected(old('status', $attendance->status) === 'Absent')>Absent</option>
            <option value="Late" @selected(old('status', $attendance->status) === 'Late')>Late</option>
        </select>
        @error('status')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit"
            class="bg-blue-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-blue-700">
        Update Attendance
    </button>

</form>

@endsection
