@extends('layouts.app')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Parent</h1>
        <a href="/parents" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            Back
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow">
        <form method="POST" action="/parents/update/{{ $parent->id }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Student</label>
                    <select name="student_id" required class="w-full border p-2 rounded">
                        <option value="">Select Student</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(old('student_id', $parent->student_id) == $student->id)>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Relationship</label>
                    <select name="relationship" required class="w-full border p-2 rounded">
                        <option value="">Select</option>
                        <option value="father" @selected(old('relationship', $parent->relationship) == 'father')>Father</option>
                        <option value="mother" @selected(old('relationship', $parent->relationship) == 'mother')>Mother</option>
                        <option value="guardian" @selected(old('relationship', $parent->relationship) == 'guardian')>Guardian</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Parent Name</label>
                    <input type="text" name="name" value="{{ old('name', $parent->name) }}" required
                        class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $parent->phone) }}" required
                        class="w-full border p-2 rounded">
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="/parents" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Update Parent
                </button>
            </div>

        </form>
    </div>

@endsection
