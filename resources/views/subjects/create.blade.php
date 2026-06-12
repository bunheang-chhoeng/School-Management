@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Add Subject</h1>

<form method="POST" action="/subjects/store"
      class="bg-white p-6 rounded-lg shadow space-y-4">

    @csrf

    <input type="text" name="name" placeholder="Name"
        value="{{ old('name') }}"
        class="w-full border p-2 rounded">
         @error('name')
    <div class="text-red-600">{{ $message }}</div>
    @enderror
        <input type="text" name="code" placeholder="Code"
            value="{{ old('code') }}"
            class="w-full border p-2 rounded">
            @error('code')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

    <div>
        <select name="class_ids[]" multiple class="w-full border p-2 rounded">
            <option value="" @selected(empty(old('class_ids')))>Select Class</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    @selected(collect(old('class_ids', []))->contains($class->id))>
                    {{ $class->name }} ({{ $class->grade_level }})
                </option>
            @endforeach
        </select>
        @error('class_ids')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <select name="teacher_ids[]" multiple class="w-full border p-2 rounded">
            <option value="" @selected(empty(old('teacher_ids')))>Select Teacher</option>
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}"
                    @selected(collect(old('teacher_ids', []))->contains($teacher->id))>
                    {{ $teacher->name }}
                </option>
            @endforeach
        </select>
        @error('teacher_ids')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <textarea name="description" placeholder="Description"
              class="w-full border h-32 p-2 rounded resize-none">{{ old('description') }}</textarea>
              @error('description')
    <div class="text-red-600">{{ $message }}</div>
    @enderror


    <button class="bg-green-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-green-700">
        Save Subject
    </button>

</form>

@endsection
