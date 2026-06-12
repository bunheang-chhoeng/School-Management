@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Edit Subject</h1>

<form method="POST" action="/subjects/update/{{ $subject->id }}"
      class="bg-white p-6 rounded-lg shadow space-y-4">

    @csrf

    <input type="text" name="name" value="{{ old('name', $subject->name) }}"
        class="w-full border p-2 rounded">
        @error('name')
    <div class="text-red-600 text-sm">{{ $message }}</div>
    @enderror

        <input type="text" name="code" placeholder="Code"
            value="{{ old('code', $subject->code) }}"
            class="w-full border p-2 rounded">
            @error('code')
    <div class="text-red-600">{{ $message }}</div>
    @enderror
    @php
    $selectedClassIds = old('class_ids', $subject->classes->pluck('id')->toArray());
    $selectedTeacherIds = old('teacher_ids', $subject->teachers->pluck('id')->toArray());
@endphp

<div>
    <select name="class_ids[]" multiple class="w-full border p-2 rounded">
        <option value="" @selected(empty($selectedClassIds))>Select Class</option>
        @foreach($classes as $class)
            <option value="{{ $class->id }}"
                @selected(in_array($class->id, $selectedClassIds))>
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
        <option value="" @selected(empty($selectedTeacherIds))>Select Teacher</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}"
                @selected(in_array($teacher->id, $selectedTeacherIds))>
                {{ $teacher->name }}
            </option>
        @endforeach
    </select>
    @error('teacher_ids')
        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
    @enderror
</div>
    <textarea name="description" placeholder="Description"
              class="w-full border h-32 p-2 rounded resize-none">{{ old('description', $subject->description) }}</textarea>
              @error('description')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

    <button class="bg-blue-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-blue-700 ">
        Update Subject
    </button>

</form>

@endsection
