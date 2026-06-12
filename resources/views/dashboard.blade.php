@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-semibold text-gray-800 mb-6">Dashboard</h1>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg border p-4">
            <p class="text-sm text-gray-500 mb-1">Total Students</p>
            <p class="text-3xl font-semibold text-gray-800">{{ $totalStudents }}</p>
        </div>
        <div class="bg-white rounded-lg border p-4">
            <p class="text-sm text-gray-500 mb-1">Total Teachers</p>
            <p class="text-3xl font-semibold text-gray-800">{{ $totalTeachers }}</p>
        </div>
        <div class="bg-white rounded-lg border p-4">
            <p class="text-sm text-gray-500 mb-1">Total Classes</p>
            <p class="text-3xl font-semibold text-gray-800">{{ $totalClasses }}</p>
        </div>
        <div class="bg-white rounded-lg border p-4">
            <p class="text-sm text-gray-500 mb-1">Total Subjects</p>
            <p class="text-3xl font-semibold text-gray-800">{{ $totalSubjects }}</p>
        </div>
    </div>

    {{-- Today's Attendance --}}
    <div class="bg-white rounded-lg border p-4">
        <h2 class="text-base font-semibold text-gray-700 mb-4">Today's Attendance</h2>
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-sm text-green-700 mb-1">Present</p>
                <p class="text-3xl font-semibold text-green-700">{{ $present }}</p>
            </div>
            <div class="bg-red-50 rounded-lg p-4 text-center">
                <p class="text-sm text-red-700 mb-1">Absent</p>
                <p class="text-3xl font-semibold text-red-700">{{ $absent }}</p>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <p class="text-sm text-yellow-700 mb-1">Late</p>
                <p class="text-3xl font-semibold text-yellow-700">{{ $late }}</p>
            </div>
        </div>
    </div>
@endsection
