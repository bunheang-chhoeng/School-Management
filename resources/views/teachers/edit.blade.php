@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Teacher</h1>

    <form method="POST" action="/teachers/update/{{ $teacher->id }}" class="bg-white p-6 rounded-lg shadow space-y-4">

        @csrf

        <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full border p-2 rounded">
        @error('name')
            <div class="text-red-600 text-sm">{{ $message }}</div>
        @enderror

        <select name="gender" class="w-full border p-2 rounded">
            <option value="">Select Gender</option>
            <option value="Male" @selected(old('gender', $teacher->gender) == 'Male')>Male</option>
            <option value="Female" @selected(old('gender', $teacher->gender) == 'Female')>Female</option>
        </select>
        @error('gender')
            <div class="text-red-600 ">{{ $message }}</div>
        @enderror


        <input type="tel" name="phone" value="{{ old('phone', $teacher->phone) }}" class="w-full border p-2 rounded">
        @error('phone')
            <div class="text-red-600 ">{{ $message }}</div>
        @enderror

        <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="w-full border p-2 rounded">
        @error('email')
            <div class="text-red-600 ">{{ $message }}</div>
        @enderror

        <input type="text" name="address" value="{{ old('address', $teacher->address) }}"
            class="w-full border p-2 rounded">
        @error('address')
            <div class="text-red-600 ">{{ $message }}</div>
        @enderror

        <button class="bg-blue-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-blue-700 ">
            Update Teacher
        </button>

    </form>
@endsection
