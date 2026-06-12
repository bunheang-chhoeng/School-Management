@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <div class="flex justify-between">
            <div>
                <h1 class="text-3xl font-bold">{{ $class->name }}</h1>
                <p class="text-gray-500">Grade {{ $class->grade_level }}</p>
            </div>
            <a href="/classes/edit/{{ $class->id }}"
                class="bg-yellow-500 text-white px-4 py-2 mb-5 hover:bg-yellow-600 rounded">
                Edit
            </a>
        </div>

        <div class="grid grid-cols-2 gap-6 mt-6">
            <div>
                <p class="text-gray-500">Grade Level</p>
                <p class="font-semibold">{{ $class->grade_level }}</p>
            </div>
        </div>
        <div>
            <p class="text-gray-500">Description</p>
            <p class="font-semibold">{{ $class->description }}</p>
        </div>

    </div>

    {{-- Context Menu --}}
    <div id="context-menu"
        class="hidden fixed z-50 min-w-[160px] overflow-hidden rounded-md border border-gray-200 bg-white p-1 shadow-md"
        style="min-width: 160px;">
        <a id="ctx-edit" href="#"
            class="relative flex cursor-default select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none hover:bg-gray-100 hover:text-gray-900 gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
            </svg>
            Edit
        </a>
        <div class="my-1 h-px bg-gray-100"></div>
        <a id="ctx-delete" href="#" onclick="return confirm('Are you sure?')"
            class="relative flex cursor-default select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none hover:bg-red-50 text-red-600 gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18" />
                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
            </svg>
            Delete
        </a>
    </div>

    <div class="bg-white rounded-xl shadow" x-data="{ editMode: false }">

        <div class="flex justify-between items-center p-4 border-b">
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-bold">Schedule</h2>
                <span x-show="editMode" x-cloak class="text-sm text-yellow-700 bg-yellow-100 px-2 py-1 rounded">
                    Editing
                </span>
            </div>

            <div class="flex gap-2">
                <a href="/schedules/create?class={{ $class->id }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Add Schedule
                </a>
                <button type="button" x-show="!editMode" @click="editMode = true"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                    Edit Schedule
                </button>
                <button type="button" x-show="editMode" x-cloak @click="editMode = false"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Done Editing
                </button>
            </div>
        </div>

        <table class="w-full border-collapse border mb-20">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Time</th>
                    <th class="border p-2">Monday</th>
                    <th class="border p-2">Tuesday</th>
                    <th class="border p-2">Wednesday</th>
                    <th class="border p-2">Thursday</th>
                    <th class="border p-2">Friday</th>
                    <th class="border p-2">Saturday</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    $timeSlots = \App\Models\Schedule::timeSlots();
                    $scheduleMap = $class->schedules->keyBy(function ($schedule) {
                        $start = \Carbon\Carbon::parse($schedule->start_time)->format('H:i:s');
                        $end = \Carbon\Carbon::parse($schedule->end_time)->format('H:i:s');
                        return $schedule->day . '|' . $start . '|' . $end;
                    });
                @endphp

                @foreach ($timeSlots as $slot)
                    <tr>
                        <td class="border p-2 text-center font-medium">{{ $slot['label'] }}</td>

                        @foreach ($days as $day)
                            @php
                                $schedule = $scheduleMap->get($day . '|' . $slot['start'] . '|' . $slot['end']);
                            @endphp
                            <td class="border p-2 text-center transition-colors"
                                :class="editMode && {{ $schedule ? 'true' : 'false' }} ? 'bg-yellow-50' : ''"
                                @if ($schedule) oncontextmenu="showContextMenu(event, '/schedules/edit/{{ $schedule->id }}', '/schedules/delete/{{ $schedule->id }}')" @endif>
                                @if ($schedule)
                                    <div class="font-bold">
                                        {{ $schedule->subject->name }}
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        {{ $schedule->teacher->name }}
                                    </div>
                                    <div x-show="editMode" x-cloak class="flex gap-3 justify-center mt-2 text-xs">
                                        <a href="/schedules/edit/{{ $schedule->id }}"
                                            class="text-blue-600 hover:underline">Edit</a>
                                        <a href="/schedules/delete/{{ $schedule->id }}"
                                            onclick="return confirm('Are you sure?')"
                                            class="text-red-600 hover:underline">Delete</a>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection

@push('scripts')
    <script>
        const menu = document.getElementById('context-menu');

        function showContextMenu(e, editUrl, deleteUrl) {
            e.preventDefault();
            document.getElementById('ctx-edit').href = editUrl;
            document.getElementById('ctx-delete').href = deleteUrl;

            menu.style.visibility = 'hidden';
            menu.classList.remove('hidden');

            const menuWidth = menu.offsetWidth;
            const menuHeight = menu.offsetHeight;
            const windowWidth = window.innerWidth;
            const windowHeight = window.innerHeight;

            // For fixed positioning, use clientX/clientY only — no scroll offset
            let x = e.clientX;
            let y = e.clientY;

            if (x + menuWidth > windowWidth) x = x - menuWidth;
            if (y + menuHeight > windowHeight) y = y - menuHeight;

            menu.style.left = x + 'px';
            menu.style.top = y + 'px';
            menu.style.visibility = 'visible';
        }

        document.addEventListener('click', () => menu.classList.add('hidden'));
        document.addEventListener('contextmenu', (e) => {
            if (!e.target.closest('td[oncontextmenu]')) {
                menu.classList.add('hidden');
            }
        });
    </script>
@endpush
