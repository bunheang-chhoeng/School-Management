@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Edit Student</h1>

<form method="POST" action="/students/update/{{ $student->id }}"
      class="bg-white p-6 rounded-lg shadow space-y-4">

    @csrf

    <input type="text" name="name" value="{{ old('name', $student->name) }}"
        class="w-full border p-2 rounded">
        @error('name')
    <div class="text-red-600 text-sm">{{ $message }}</div>
    @enderror

        <select name="gender" class="w-full border p-2 rounded">
            <option value="">Select Gender</option>
            <option value="Male" @selected(old('gender', $student->gender) == 'Male')>Male</option>
            <option value="Female" @selected(old('gender', $student->gender) == 'Female')>Female</option>
        </select>
         @error('gender')
    <div class="text-red-600 ">{{ $message }}</div>
    @enderror

            <input type="date" name="dob" value="{{ old('dob', $student->dob) }}"
        class="w-full border p-2 rounded">
         @error('dob')
    <div class="text-red-600 ">{{ $message }}</div>
    @enderror

            <input type="tel" name="phone" value="{{ old('phone', $student->phone) }}"
        class="w-full border p-2 rounded">
         @error('phone')
    <div class="text-red-600 ">{{ $message }}</div>
    @enderror

            <input type="text" name="address" value="{{ old('address', $student->address) }}"
        class="w-full border p-2 rounded">
         @error('address')
    <div class="text-red-600 ">{{ $message }}</div>
    @enderror

        @php
            $selectedClassIds = old('class_ids', $student->classes->pluck('id')->toArray());
        @endphp

        <select name="class_ids[]" multiple class="w-full border p-2 rounded">
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    @selected(in_array($class->id, $selectedClassIds))>
                    {{ $class->name }} ({{ $class->grade_level }})
                </option>
            @endforeach
        </select>
            @error('class_ids')
            <div class="text-red-600">{{ $message }}</div>
            @enderror
            @error('class_ids.*')
            <div class="text-red-600">{{ $message }}</div>
            @enderror

    <button class="bg-blue-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-blue-700 ">
        Update Student
    </button>

</form>

@endsection
