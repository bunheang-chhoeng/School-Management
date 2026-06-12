@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6">
            Edit Schedule for {{ $selectedClass->name }}
        </h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $currentTimeSlot =
                \Carbon\Carbon::parse($schedule->start_time)->format('H:i:s') .
                '|' .
                \Carbon\Carbon::parse($schedule->end_time)->format('H:i:s');
        @endphp

        <form action="/schedules/update/{{ $schedule->id }}" method="POST" class="space-y-4">
            @csrf

            <!-- Class -->
            <div>
                <label class="block font-medium">Class</label>
                <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                <p class="w-full border rounded p-2 bg-gray-50 font-semibold">
                    {{ $selectedClass->name }}
                    <span class="text-gray-500 font-normal">(Grade {{ $selectedClass->grade_level }})</span>
                </p>
            </div>

            <!-- Subject -->
            <div>
                <label class="block font-medium">Subject</label>
                @if ($subjects->isEmpty())
                    <p class="w-full border rounded p-2 bg-yellow-50 text-yellow-800">
                        No subjects assigned to this class yet. Add subjects under Subjects first.
                    </p>
                @else
                    <select name="subject_id" id="subject_id" class="w-full border rounded p-2" required
                        onchange="reloadWithSubject(this.value)">
                        <option value="">Select Subject</option>

                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                {{ (string) old('subject_id', $schedule->subject_id) === (string) $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <!-- Teacher -->
            <div>
                <label class="block font-medium">Teacher</label>

                @if ($teachers->isNotEmpty())
                    <select name="teacher_id" class="w-full border rounded p-2" required>
                        <option value="">Select Teacher</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}"
                                {{ (string) old('teacher_id', $schedule->teacher_id) === (string) $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                @elseif(old('subject_id', $schedule->subject_id))
                    <p class="w-full border rounded p-2 bg-yellow-50 text-yellow-800">
                        No teacher assigned to this subject yet. Assign one under Subjects first.
                    </p>
                @else
                    <p class="w-full border rounded p-2 bg-gray-50 text-gray-500">
                        Select a subject to see the assigned teacher.
                    </p>
                @endif
            </div>

            <!-- Day -->
            <div>
                <label class="block font-medium">Day</label>
                <select name="day" class="w-full border rounded p-2" required>
                    <option value="">Select Day</option>
                    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                        <option value="{{ $day }}" {{ old('day', $schedule->day) === $day ? 'selected' : '' }}>
                            {{ $day }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Time -->
            <div>
                <label class="block font-medium">Time Slot</label>
                <select name="time_slot" class="w-full border rounded p-2" required>
                    <option value="">Select Time Slot</option>
                    @foreach (\App\Models\Schedule::timeSlots() as $slot)
                        <option value="{{ $slot['start'] }}|{{ $slot['end'] }}"
                            {{ old('time_slot', $currentTimeSlot) === $slot['start'] . '|' . $slot['end'] ? 'selected' : '' }}>
                            {{ $slot['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center pt-4">
                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 {{ $subjects->isEmpty() || $teachers->isEmpty() ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ $subjects->isEmpty() || $teachers->isEmpty() ? 'disabled' : '' }}>
                        Update
                    </button>

                    <a href="/classes/{{ $selectedClass->id }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">
                        Cancel
                    </a>
                </div>

            
            </div>

        </form>
    </div>

    <script>
        function reloadWithSubject(subjectId) {
            const params = new URLSearchParams();
            if (subjectId) {
                params.set('subject_id', subjectId);
            }
            window.location.href = '/schedules/edit/{{ $schedule->id }}?' + params.toString();
        }
    </script>
@endsection
