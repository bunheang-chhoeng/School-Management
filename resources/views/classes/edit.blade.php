@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Class</h1>

    <form method="POST" action="/classes/update/{{ $classes->id }}" class="bg-white p-6 rounded-lg shadow space-y-4">

        @csrf

        <input type="text" name="name" value="{{ old('name', $classes->name) }}" class="w-full border p-2 rounded">
        @error('name')
            <div class="text-red-600 text-sm">{{ $message }}</div>
        @enderror

        <input type="text" name="grade_level" placeholder="Grade Level"
            value="{{ old('grade_level', $classes->grade_level) }}" class="w-full border p-2 rounded">
        @error('grade_level')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        <textarea name="description" placeholder="Description" class="w-full border h-32 p-2 rounded resize-none">{{ old('description', $classes->description) }}</textarea>
        @error('description')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        
        <button class="bg-blue-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-blue-700 ">
            Update Class
        </button>

    </form>
@endsection
