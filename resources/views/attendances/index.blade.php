@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Attendance Records</h1>
        @role('teacher')
            @can('attendance.mark')
                <a href="/attendances/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    + Mark Attendance
                </a>
            @endcan
        @endrole
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="/attendances" class="mb-6">
        <div class="flex flex-wrap gap-2 items-end">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Class</label>
                <select name="class_id" class="border p-2 rounded min-w-[180px] truncate overflow-hidden">
                    <option value="">All Classes</option>
                    @foreach ($classes ?? [] as $class)
                        <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                            {{ $class->name }} ({{ $class->grade_level }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Date</label>
                <input type="date" name="date" value="{{ request('date') }}" class="border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Status</label>
                <select name="status" class="border p-2 rounded min-w-[140px]">
                    <option value="">All</option>
                    <option value="Present" @selected(request('status') == 'Present')>Present</option>
                    <option value="Absent" @selected(request('status') == 'Absent')>Absent</option>
                    <option value="Late" @selected(request('status') == 'Late')>Late</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 cursor-pointer text-white px-4 py-2 rounded hover:bg-blue-700">
                Filter
            </button>

            @if (request()->hasAny(['class_id', 'date', 'status']))
                <a href="/attendances" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Clear
                </a>
            @endif
        </div>
    </form>

    <div class="bg-white shadow rounded-lg mb-10">
        <table class="w-full text-left">
            <thead class="bg-gray-200 text-gray-700">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Date</th>
                    <th class="p-3">Class</th>
                    <th class="p-3">Student</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($attendances as $attendance)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $attendance->attendance_date }}</td>
                        <td class="p-3">{{ $attendance->class?->name ?? '—' }}</td>
                        <td class="p-3">{{ $attendance->student?->name ?? '—' }}</td>
                        <td class="p-3">
                            @if ($attendance->status === 'Present')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Present</span>
                            @elseif($attendance->status === 'Absent')
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Absent</span>
                            @elseif($attendance->status === 'Late')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Late</span>
                            @else
                                {{ $attendance->status }}
                            @endif
                        </td>
                        <td class="p-3 space-x-2">
                            <a href="/attendances/edit/{{ $attendance->id }}"
                                class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                                Edit
                            </a>
                            <a href="/attendances/delete/{{ $attendance->id }}"
                                onclick="return confirm('Are you sure you want to delete this attendance?')"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Delete
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            No attendance records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
