<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Employee;
use App\Models\StudentFee;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        
        // Financial Metrics
        $totalFeesCollection = StudentFee::sum('paid_amount');
        $todayRevenue = StudentFee::where('date', $today)->sum('paid_amount');
        $totalDueFees = StudentFee::sum('due_amount');
        
        // Student Attendance Stats (Today)
        $totalStudents = Student::count();
        $presentToday = StudentAttendance::where('date', $today)->where('attend_status', 'Present')->count();
        $absentToday = StudentAttendance::where('date', $today)->where('attend_status', 'Absent')->count();
        $lateToday = StudentAttendance::where('date', $today)->where('attend_status', 'Late')->count();
        $halfDayToday = StudentAttendance::where('date', $today)->where('attend_status', 'Half_Day')->count();
        
        // Staff Stats
        $totalStaff = Employee::count();
        
        // Attendance per Class table data
        // We'll aggregate from StudentAttendance for TODAY
        $dailyAttendanceByClass = DB::table('student_attendances')
            ->join('academic_classes', 'student_attendances.class_id', '=', 'academic_classes.id')
            ->select(
                'academic_classes.class_name', 
                DB::raw('count(*) as total'),
                DB::raw("sum(case when attend_status = 'Present' then 1 else 0 end) as present"),
                DB::raw("sum(case when attend_status = 'Absent' then 1 else 0 end) as absent"),
                DB::raw("sum(case when attend_status = 'Late' then 1 else 0 end) as late")
            )
            ->where('date', $today)
            ->groupBy('student_attendances.class_id', 'academic_classes.class_name')
            ->get();

        // Recent staff logins (Showing latest employees)
        $staffMembers = Employee::with(['empToDepartment', 'empToDesignation'])->latest()->take(5)->get();

        return view('superadmin.dashboard', compact(
            'totalFeesCollection', 'todayRevenue', 'totalDueFees', 
            'totalStudents', 'presentToday', 'absentToday', 'lateToday', 'halfDayToday',
            'totalStaff', 'dailyAttendanceByClass', 'staffMembers'
        ));
    }

    public function TeacherDashboard()
    {
        $activeSession = \App\Models\AcademicSession::where('status', 'Active')->first();
        $user = auth()->user();
        $teacher = Employee::where('emp_user_id', $user->id)->first();
        
        $totalStudents = 0;
        $totalClassesAssigned = 0;
        $todayRoutine = collect();
        $upcomingHoliday = null;

        if ($teacher && $activeSession) {
            // My Class Routine (All assigned classes)
            $routines = \App\Models\ClassRoutine::with(['classRoutineClass', 'classRoutineSection', 'classRoutineSubject'])
                ->where('teacher_id', $teacher->id)
                ->where('session_id', $activeSession->id)
                ->get();

            $totalClassesAssigned = $routines->count();

            // Total students in those assigned classes and sections
            $assignedClassIds = $routines->pluck('class_id')->unique();
            $assignedSectionIds = $routines->pluck('section_id')->unique();
            
            $totalStudents = \App\Models\PromotionStdRel::where('academic_session_id', $activeSession->id)
                ->whereIn('class_id', $assignedClassIds)
                ->whereIn('section_id', $assignedSectionIds)
                ->count();

            // Today's Routine
            $currentDayName = \Carbon\Carbon::now()->format('l'); // 'Monday', 'Tuesday'
            $todayRoutine = $routines->where('class_day', $currentDayName)->sortBy('class_start_time');
        }

        // Upcoming holiday
        $upcomingHoliday = \App\Models\AcademicCalendar::where('type', 'holiday')
            ->where('status', 'active')
            ->where('start_date', '>=', \Carbon\Carbon::today())
            ->orderBy('start_date', 'asc')
            ->first();

        return view('teacher.dashboard', compact('user', 'teacher', 'totalStudents', 'totalClassesAssigned', 'upcomingHoliday', 'todayRoutine'));
    }

    public function StudentDashboard()
    {
        $activeSession = \App\Models\AcademicSession::where('status', 'Active')->first();
        $user = auth()->user();
        $student = Student::where('user_auth_id', $user->id)->first();

        if (!$student || !$activeSession) {
            return view('student.dashboard', [
                'user' => $user,
                'student' => $student,
                'activeSession' => $activeSession,
                'presentCount' => 0,
                'absentCount' => 0,
                'lateCount' => 0,
                'totalFees' => 0,
                'paidFees' => 0,
                'dueFees' => 0,
                'todayRoutine' => collect(),
                'upcomingHoliday' => null,
                'recentMarks' => collect(),
                'promotion' => null,
                'error' => 'Access Denied: You are not recognized as a registered student or no active academic session found.'
            ]);
        }

        // Current Promotion
        $promotion = \App\Models\PromotionStdRel::where('student_id', $student->id)
            ->where('academic_session_id', $activeSession->id)
            ->with(['promotionToClass', 'promotionToSection'])
            ->first();

        // Attendance stats for current month
        $monthStart = \Carbon\Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = \Carbon\Carbon::now()->endOfMonth()->toDateString();
        $attendance = \App\Models\StudentAttendance::where('student_id', $student->id)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        $presentCount = $attendance->where('attend_status', 'Present')->count();
        $absentCount = $attendance->where('attend_status', 'Absent')->count();
        $lateCount = $attendance->where('attend_status', 'Late')->count();

        // Financial status
        $totalFees = \App\Models\StudentFee::where('student_id', $student->id)->sum('total_amount');
        $paidFees = \App\Models\StudentFee::where('student_id', $student->id)->sum('paid_amount');
        $dueFees = \App\Models\StudentFee::where('student_id', $student->id)->sum('due_amount');

        // Today's Routine
        $todayRoutine = collect();
        if ($promotion) {
            $currentDayName = \Carbon\Carbon::now()->format('l');
            $todayRoutine = \App\Models\ClassRoutine::with(['classRoutineSubject', 'classRoutineTeacher'])
                ->where('class_id', $promotion->class_id)
                ->where('section_id', $promotion->section_id)
                ->where('session_id', $activeSession->id)
                ->where('class_day', $currentDayName)
                ->orderBy('class_start_time', 'asc')
                ->get();
        }

        // Upcoming holiday
        $upcomingHoliday = \App\Models\AcademicCalendar::where('type', 'holiday')
            ->where('status', 'active')
            ->where('start_date', '>=', \Carbon\Carbon::today())
            ->orderBy('start_date', 'asc')
            ->first();

        // Recent Exam Marks (Top 5)
        $recentMarks = \App\Models\ExamMarks::with(['subject', 'exam'])
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'user', 'student', 'promotion', 'activeSession',
            'presentCount', 'absentCount', 'lateCount',
            'totalFees', 'paidFees', 'dueFees',
            'todayRoutine', 'upcomingHoliday', 'recentMarks'
        ));
    }
}
