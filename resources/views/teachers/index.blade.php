@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Teachers</h1>

    <a href="/teachers/create"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Add Teacher
    </a>
</div>

<form method="GET" action="/teachers" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" placeholder="Search by name..."
               value="{{ request('search') }}"
               class="flex-1 border p-2 rounded">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">
            Search
        </button>

        @if(request('search'))
            <a href="/teachers" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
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
                <th class="p-3">Phone Number</th>
                <th class="p-3">Email</th>
                <th class="p-3">Address</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse($teachers as $teacher)
            <tr class="border-b hover:bg-gray-50">

                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $teacher->name }}</td>
                <td class="p-3">{{ $teacher->gender }}</td>
                <td class="p-3">{{ $teacher->phone }}</td>
                <td class="p-3">{{ $teacher->email }}</td>
                <td class="p-3">{{ $teacher->address }}</td>

                <td class="p-3 space-x-2">

                    <a href="/teachers/edit/{{ $teacher->id }}"
                       class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                        Edit
                    </a>

                    <a href="/teachers/delete/{{ $teacher->id }}"
                       onclick="return confirm('Are you sure you want to delete this teacher?')"
                       class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Delete
                    </a>

                </td>

            </tr>
        @empty
            <tr>
                <td colspan="7" class="p-4 text-center text-gray-500">
                    No teachers found.
                </td>
            </tr>
        @endforelse
        </tbody>

    </table>
</div>

@endsection
