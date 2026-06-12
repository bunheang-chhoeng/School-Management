@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Students</h1>

        <a href="/students/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Student
        </a>
    </div>

    <form method="GET" action="/students" class="mb-6">
        <div class="flex gap-2">
            <input type="text" name="search" placeholder="Search by name..." value="{{ request('search') }}"
                class="flex-1 border p-2 rounded">

            <select name="class_id" class="border p-2 rounded pr-10">
                <option value="">All Classes</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">
                Search
            </button>

            @if (request('search') || request('class_id'))
                <a href="/students" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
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
                    <th class="p-3">Name</th>
                    <th class="p-3">Gender</th>
                    <th class="p-3">Date of Birth</th>
                    <th class="p-3">Phone Number</th>
                    <th class="p-3">Address</th>
                    <th class="p-3">Class</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($students as $student)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $student->name }}</td>
                        <td class="p-3">{{ $student->gender }}</td>
                        <td class="p-3">{{ $student->dob }}</td>
                        <td class="p-3">{{ $student->phone }}</td>
                        <td class="p-3">{{ $student->address }}</td>
                        <td class="p-3 relative group">
                            @php
                                $classes = $student->classes->pluck('name');
                                $visible = $classes->take(1);
                                $hiddenCount = $classes->count() - 1;
                            @endphp

                            <div class="truncate max-w-[200px]">
                                {{ $visible->join(', ') }}
                                @if ($hiddenCount > 0)
                                    , +{{ $hiddenCount }} more
                                @endif
                            </div>

                            {{-- Hover tooltip --}}
                            @if ($classes->count() > 1)
                                <div
                                    class="absolute z-50 hidden group-hover:block bg-black text-white text-sm p-2 rounded shadow-lg mt-1 w-max max-w-xs">
                                    {{ $classes->join(', ') }}
                                </div>
                            @endif
                        </td>

                        <td class="p-3 space-x-2">

                            <a href="/students/edit/{{ $student->id }}"
                                class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                                Edit
                            </a>

                            <a href="/students/delete/{{ $student->id }}"
                                onclick="return confirm('Are you sure you want to delete this student?')"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Delete
                            </a>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-4 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
@endsection
