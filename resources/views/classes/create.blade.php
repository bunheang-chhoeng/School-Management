@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Add Class</h1>

<form method="POST" action="/classes/store"
      class="bg-white p-6 rounded-lg shadow space-y-4">
    @csrf

    <input type="text" name="name" placeholder="Name"
        value="{{ old('name') }}"
        class="w-full border p-2 rounded">
         @error('name')
    <div class="text-red-600">{{ $message }}</div>
    @enderror
        <input type="text" name="grade_level" placeholder="Grade Level"
            value="{{ old('grade_level') }}"
            class="w-full border p-2 rounded">
            @error('grade_level')
    <div class="text-red-600">{{ $message }}</div>
    @enderror
    <textarea name="description" placeholder="Description"
              class="w-full border h-32 p-2 rounded resize-none">{{ old('description') }}</textarea>
              @error('description')
    <div class="text-red-600">{{ $message }}</div>
    @enderror

    <button class="bg-green-600 text-white cursor-pointer px-4 py-2 rounded hover:bg-green-700">
        Save Class
    </button>

</form>

@endsection
