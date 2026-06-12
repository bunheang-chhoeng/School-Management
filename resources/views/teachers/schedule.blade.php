@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded shadow">

        <h1 class="text-2xl font-bold mb-4">My Teaching Schedule</h1>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Day</th>
                    <th class="border p-2">Time</th>
                    <th class="border p-2">Class</th>
                    <th class="border p-2">Subject</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($schedules as $schedule)
                    <tr>
                        <td class="border text-center p-2">{{ $schedule->day }}</td>

                        <td class="border text-center p-2">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </td>

                        <td class="border text-center p-2">
                            {{ $schedule->class->name }}
                        </td>

                        <td class="border text-center p-2">
                            {{ $schedule->subject->name }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
