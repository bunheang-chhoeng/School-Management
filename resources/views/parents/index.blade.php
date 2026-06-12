@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Parent Information</h1>
    <a href="/parents/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Add Parent
    </a>
</div>
<form method="GET" action="/parents" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" placeholder="Search by name, or student..."
               value="{{ request('search') }}"
               class="flex-1 border p-2 rounded">
        <button type="submit" class="bg-blue-600 cursor-pointer text-white px-4 py-2 rounded hover:bg-blue-700">
            Search
        </button>
        @if(request('search'))
            <a href="/parents" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Clear
            </a>
        @endif
    </div>
</form>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Parent Name</th>
                <th class="p-3">Phone Number</th>
                <th class="p-3">Relationship</th>
                <th class="p-3">Student</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($parents as $parent)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3 font-medium">{{ $parent->name }}</td>
                <td class="p-3">{{ $parent->phone }}</td>
                <td class="p-3">
                    @php
                        $colors = [
                            'father'   => 'bg-blue-100 text-blue-500',
                            'mother'   => 'bg-red-100 text-red-800',
                            'guardian' => 'bg-green-100 text-green-800',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$parent->relationship] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($parent->relationship) }}
                    </span>
                </td>
                <td class="p-3">{{ $parent->student->name ?? '—' }}</td>
                <td class="p-3 space-x-2">
                    <a href="/parents/edit/{{ $parent->id }}"
                       class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                        Edit
                    </a>
                    <a href="/parents/delete/{{ $parent->id }}"
                       onclick="return confirm('Are you sure?')"
                       class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Delete
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="p-4 text-center text-gray-500">No parent records found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
