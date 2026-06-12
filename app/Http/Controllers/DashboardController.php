<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {

        $totalStudents   = Student::count();
        $totalTeachers   = Teacher::count();
        $totalClasses    = ClassModel::count();
        $totalSubjects   = Subject::count();

        $todayAttendance = Attendance::whereDate('attendance_date', today())
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $present = $todayAttendance['Present'] ?? 0;
        $absent  = $todayAttendance['Absent']  ?? 0;
        $late    = $todayAttendance['Late']    ?? 0;

        return view('dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'present',
            'absent',
            'late'
        ));
    }


}
