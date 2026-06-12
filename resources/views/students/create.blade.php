@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Add Student</h1>

<form method="POST" action="/students/store"
      class="bg-white p-6 rounded-lg shadow space-y-4">

    @csrf

    <input type="text" name="name" placeholder="Name"
        value="{{ old('name') }}"
        class="w-full border p-2 rounded">
         @error('name')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

     <select name="gender" class="w-full border p-2 rounded">
        <option value="">Select Gender</option>
        <option value="Male" @selected(old('gender') == 'Male')>Male</option>
        <option value="Female" @selected(old('gender') == 'Female')>Female</option>
    </select>
         @error('gender')
    <div class="text-red-600">{{ $message }}</div>
    @enderror
        <input type="date" name="dob" placeholder="Date of Birth"
            value="{{ old('dob') }}"
            class="w-full border p-2 rounded">
            @error('dob')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

     <input type="text" name="phone" placeholder="Phone"
        value="{{ old('phone') }}"
        class="w-full border p-2 rounded">
         @error('phone')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

    <input type="text" name="address" placeholder="Address"
            value="{{ old('address') }}"
            class="w-full border p-2 rounded">
            @error('address')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

    {{-- <input type="email" name="email" placeholder="Email"
        value="{{ old('email') }}"
        class="w-full border p-2 rounded">
         @error('email')
    <div class="text-red-600">{{ $message }}</div>
    @enderror --}}

    <select name="class_ids[]" multiple class="w-full border p-2 rounded">
        @foreach($classes as $class)
            <option value="{{ $class->id }}"
                @selected(collect(old('class_ids', []))->contains($class->id))>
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

    <button class="bg-green-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-green-700">
        Save Student
    </button>

</form>

@endsection
