@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Subjects</h1>

    <a href="/subjects/create"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Add subject
    </a>
</div>

<form method="GET" action="/subjects" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" placeholder="Search by name, email, or phone..."
               value="{{ request('search') }}"
               class="flex-1 border p-2 rounded">
        <button type="submit" class="bg-blue-600 cursor-pointer text-white px-4 py-2 rounded hover:bg-blue-700">
            Search
        </button>
        @if(request('search'))
            <a href="/subjects" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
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
                <th class="p-3">Code</th>
                <th class="p-3">Class</th>
                <th class="p-3">Teacher</th>
                <th class="p-3">Description</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse($subjects as $subject)
            <tr class="border-b hover:bg-gray-50">

                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $subject->name }}</td>
                <td class="p-3">{{ $subject->code }}</td>
                <td class="p-3 relative group">
                    @php
                        $classes = $subject->classes->pluck('name');
                        $visible = $classes->take(3);
                        $hiddenCount = $classes->count() - 3;
                    @endphp

                    <div class="truncate max-w-[200px]">
                        {{ $visible->join(', ') }}
                        @if($hiddenCount > 0)
                            , +{{ $hiddenCount }} more
                        @endif
                    </div>

                    {{-- Hover tooltip --}}
                    @if($classes->count() > 3)
                        <div class="absolute z-50 hidden group-hover:block bg-black text-white text-sm p-2 rounded shadow-lg mt-1 w-max max-w-xs">
                            {{ $classes->join(', ') }}
                        </div>
                    @endif
                </td>
                <td class="p-3">{{ $subject->teachers->pluck('name')->join(', ') }}</td>
                <td class="p-3">{{ $subject->description }}</td>

                <td class="p-3 space-x-2">

                    <a href="/subjects/edit/{{ $subject->id }}"
                       class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                        Edit
                    </a>

                    <a href="/subjects/delete/{{ $subject->id }}"
                       onclick="return confirm('Are you sure you want to delete this subject?')"
                       class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Delete
                    </a>

                </td>

            </tr>
        @empty
            <tr>
                <td colspan="8" class="p-4 text-center text-gray-500">
                    No subjects found.
                </td>
            </tr>
        @endforelse
        </tbody>

    </table>
</div>

@endsection
