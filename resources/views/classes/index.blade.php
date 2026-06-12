@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Classes</h1>

        <a href="/classes/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Class
        </a>
    </div>

    <form method="GET" action="/classes" class="mb-6">
        <div class="flex gap-2">
            <input type="text" name="search" placeholder="Search by name, email, or phone..."
                value="{{ request('search') }}" class="flex-1 border p-2 rounded">
            <button type="submit" class="bg-blue-600 cursor-pointer text-white px-4 py-2 rounded hover:bg-blue-700">
                Search
            </button>
            @if (request('search'))
                <a href="/classes" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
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
                    <th class="p-3">Grade Level</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($classes as $class)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $class->name }}</td>
                        <td class="p-3 pl-12">{{ $class->grade_level }}</td>
                        <td class="p-3">{{ $class->description }}</td>
                        <td class="p-3 space-x-2">

                            <a href="/classes/{{ $class->id }}"
                                class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                View
                            </a>
                            <a href="/classes/edit/{{ $class->id }}"
                                class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                                Edit
                            </a>

                            <a href="/classes/delete/{{ $class->id }}"
                                onclick="return confirm('Are you sure you want to delete this class?')"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Delete
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">
                            No classes found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
@endsection
