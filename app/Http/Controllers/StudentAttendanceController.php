<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\StudentAttendance;
use App\Models\AcademicSession;
use App\Models\AcademicClass;
use App\Models\AcademicSection;
use App\Models\PromotionStdRel;
use App\Models\Student;
use App\Models\ClassRoutine;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class StudentAttendanceController extends Controller
{
    public function ManageAttendance(Request $request)
    {
        $acSession = AcademicSession::all();
        $acClass = AcademicClass::all();

        $students = null;
        $date = null;
        $attendances = null;
        
        if ($request->isMethod('post')) {
            $request->validate([
                'session_id' => 'required',
                'class_id' => 'required',
                'date' => 'required|date'
            ]);

            $sessionId = $request->session_id;
            $classId = $request->class_id;
            $sectionId = $request->section_id;
            $date = $request->date;

            $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->when($sectionId, function($q) use ($sectionId) {
                    $q->where('section_id', $sectionId);
                })->where('status', 'active')->get();

            $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
            $attendances = StudentAttendance::where('date', $date)
                ->where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->when($sectionId, function($q) use ($sectionId) {
                    $q->where('section_id', $sectionId);
                })->get()->keyBy('student_id');
        }

        return view('superadmin.attendance.manage_attendance', compact('acSession', 'acClass', 'students', 'date', 'attendances', 'request'));
    }

    public function StoreAttendance(Request $request)
    {
        $attendances = $request->attendances; // array [student_id => status]
        $date = $request->date;
        $sessionId = $request->session_id;
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        if ($attendances) {
            foreach ($attendances as $student_id => $status) {
                StudentAttendance::updateOrCreate(
                    [
                        'date' => $date,
                        'student_id' => $student_id,
                        'academic_session_id' => $sessionId,
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                    ],
                    [
                        'attend_status' => $status
                    ]
                );
            }
        }

        return redirect()->back()->with(['message' => 'Attendance Saved Successfully', 'alert-type' => 'success']);
    }

    public function MonthlyReport(Request $request)
    {
        $acSession = AcademicSession::all();
        $acClass = AcademicClass::all();

        $students = null;
        $month = null;
        $year = null;
        $attendances = null;
        $daysInMonth = 0;
        $holidayDates = [];

        if ($request->isMethod('post')) {
            $month = $request->month; // YYYY-MM
            $year = date('Y', strtotime($month));
            $m = date('m', strtotime($month));
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $year);

            $sessionId = $request->session_id;
            $classId = $request->class_id;
            $sectionId = $request->section_id;

            $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->when($sectionId, function($q) use ($sectionId) {
                    $q->where('section_id', $sectionId);
                })->where('status', 'active')->get();

            $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
            
            $attendancesQuery = StudentAttendance::whereYear('date', $year)
                ->whereMonth('date', $m)
                ->where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->when($sectionId, function($q) use ($sectionId) {
                    $q->where('section_id', $sectionId);
                })->get();

            $attendances = [];
            foreach ($attendancesQuery as $att) {
                $day = (int)date('d', strtotime($att->date));
                $attendances[$att->student_id][$day] = $att->attend_status;
            }

            // Fetch Holidays
            $holidays = \App\Models\AcademicCalendar::where('status', 'active')
                ->where(function($query) use ($year, $m) {
                    $firstDay = "$year-$m-01";
                    $lastDay = date('Y-m-t', strtotime($firstDay));
                    $query->whereBetween('start_date', [$firstDay, $lastDay])
                          ->orWhereBetween('end_date', [$firstDay, $lastDay])
                          ->orWhere(function($q) use ($firstDay, $lastDay) {
                              $q->where('start_date', '<=', $firstDay)
                                ->where('end_date', '>=', $lastDay);
                          });
                })->get();
            
            $holidayDates = [];
            foreach($holidays as $h) {
                $begin = new \DateTime($h->start_date);
                $end = new \DateTime($h->end_date);
                $end = $end->modify('+1 day'); 

                $interval = new \DateInterval('P1D');
                $daterange = new \DatePeriod($begin, $interval ,$end);

                foreach($daterange as $date){
                    if($date->format('m') == $m && $date->format('Y') == $year) {
                        $holidayDates[(int)$date->format('d')] = $h->title;
                    }
                }
            }
        }

        return view('superadmin.attendance.monthly_report', compact('acSession', 'acClass', 'students', 'month', 'daysInMonth', 'attendances', 'holidayDates', 'request'));
    }

    public function TeacherManageAttendance(Request $request)
    {
        $allExam = [];
        $acSession = AcademicSession::all();
        
        $user = Auth::user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first();
        $teacherId = $teacher->id;
        
        $authClass = ClassRoutine::where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })->get();
            
        $classIds = $authClass->pluck('class_id')->unique();
        $acClass = AcademicClass::whereIn('id', $classIds)->get();

        $students = null;
        $date = null;
        $attendances = null;
        
        if ($request->isMethod('post')) {
            $request->validate([
                'session_id' => 'required',
                'class_id' => 'required',
                'section_id' => 'required',
                'date' => 'required|date'
            ]);

            // Validate Ownership
            $isAssigned = ClassRoutine::where('teacher_id', $teacherId)
                ->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id)
                ->first();

            if (!$isAssigned) {
                return back()->with(['message' => 'Unauthorized access to this class section.', 'alert-type' => 'error']);
            }

            $sessionId = $request->session_id;
            $classId = $request->class_id;
            $sectionId = $request->section_id;
            $date = $request->date;

            $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->where('status', 'active')->get();

            $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
            $attendances = StudentAttendance::where('date', $date)
                ->where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->get()->keyBy('student_id');
        }

        return view('teacher.attendance.manage_attendance', compact('acSession', 'acClass', 'students', 'date', 'attendances', 'request'));
    }

    public function TeacherStoreAttendance(Request $request)
    {
        // Ownership check before store
        $user = Auth::user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first();
        $teacherId = $teacher->id;

        $isAssigned = ClassRoutine::where('teacher_id', $teacherId)
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->first();

        if (!$isAssigned) {
            return back()->with(['message' => 'Unauthorized access.', 'alert-type' => 'error']);
        }

        $attendances = $request->attendances;
        $date = $request->date;
        $sessionId = $request->session_id;
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        if ($attendances) {
            foreach ($attendances as $student_id => $status) {
                StudentAttendance::updateOrCreate(
                    [
                        'date' => $date,
                        'student_id' => $student_id,
                        'academic_session_id' => $sessionId,
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                    ],
                    [
                        'attend_status' => $status
                    ]
                );
            }
        }

        return redirect()->back()->with(['message' => 'Attendance Saved Successfully', 'alert-type' => 'success']);
    }

    public function TeacherMonthlyReport(Request $request)
    {
        $acSession = AcademicSession::all();
        
        $user = Auth::user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first();
        $teacherId = $teacher->id;
        
        $authClass = ClassRoutine::where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })->get();
            
        $classIds = $authClass->pluck('class_id')->unique();
        $acClass = AcademicClass::whereIn('id', $classIds)->get();

        $students = null;
        $month = null;
        $year = null;
        $attendances = null;
        $daysInMonth = 0;
        $holidayDates = [];

        if ($request->isMethod('post')) {
            $request->validate([
                'session_id' => 'required',
                'class_id' => 'required',
                'section_id' => 'required',
                'month' => 'required'
            ]);

            // Ownership check
            $isAssigned = ClassRoutine::where('teacher_id', $teacherId)
                ->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id)
                ->first();

            if (!$isAssigned) {
                return back()->with(['message' => 'Unauthorized access.', 'alert-type' => 'error']);
            }

            $month = $request->month; 
            $year = date('Y', strtotime($month));
            $m = date('m', strtotime($month));
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$m, (int)$year);

            $sessionId = $request->session_id;
            $classId = $request->class_id;
            $sectionId = $request->section_id;

            $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->where('status', 'active')->get();

            $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
            
            $attendancesQuery = StudentAttendance::whereYear('date', $year)
                ->whereMonth('date', $m)
                ->where('academic_session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->get();

            $attendances = [];
            foreach ($attendancesQuery as $att) {
                $day = (int)date('d', strtotime($att->date));
                $attendances[$att->student_id][$day] = $att->attend_status;
            }

            // Fetch Holidays
            $holidays = \App\Models\AcademicCalendar::where('status', 'active')
                ->where(function($query) use ($year, $m) {
                    $firstDay = "$year-$m-01";
                    $lastDay = date('Y-m-t', strtotime($firstDay));
                    $query->whereBetween('start_date', [$firstDay, $lastDay])
                          ->orWhereBetween('end_date', [$firstDay, $lastDay])
                          ->orWhere(function($q) use ($firstDay, $lastDay) {
                              $q->where('start_date', '<=', $firstDay)
                                ->where('end_date', '>=', $lastDay);
                          });
                })->get();
            
            foreach($holidays as $h) {
                $begin = new \DateTime($h->start_date);
                $end = new \DateTime($h->end_date);
                $end = $end->modify('+1 day'); 
                $interval = new \DateInterval('P1D');
                $daterange = new \DatePeriod($begin, $interval ,$end);
                foreach($daterange as $date){
                    if($date->format('m') == $m && $date->format('Y') == $year) {
                        $holidayDates[(int)$date->format('d')] = $h->title;
                    }
                }
            }
        }

        return view('teacher.attendance.monthly_report', compact('acSession', 'acClass', 'students', 'month', 'daysInMonth', 'attendances', 'holidayDates', 'request'));
    }

    public function StudentAttendanceReport(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('user_auth_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->back()->with(['message' => 'Student record not found.', 'alert-type' => 'error']);
        }

        $month = $request->month ?? date('Y-m'); 
        $year = date('Y', strtotime($month));
        $m = date('m', strtotime($month));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$m, (int)$year);

        // Get student's current enrollment
        $promotion = PromotionStdRel::where('student_id', $student->id)
            ->where('status', 'active')
            ->first();

        if (!$promotion) {
            $attendances = [];
            $presentCount = 0; $absentCount = 0; $lateCount = 0; $holidayDates = [];
            return view('student.attendance.report', compact('student', 'month', 'daysInMonth', 'attendances', 'holidayDates', 'presentCount', 'absentCount', 'lateCount', 'promotion'));
        }

        $attendancesQuery = StudentAttendance::where('student_id', $student->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->get();

        $attendances = [];
        $presentCount = 0;
        $absentCount = 0;
        $lateCount = 0;

        foreach ($attendancesQuery as $att) {
            $day = (int)date('d', strtotime($att->date));
            $attendances[$day] = $att->attend_status;
            
            if ($att->attend_status == 'Present') $presentCount++;
            elseif ($att->attend_status == 'Absent') $absentCount++;
            elseif ($att->attend_status == 'Late') $lateCount++;
        }

        // Fetch Holidays
        $holidays = \App\Models\AcademicCalendar::where('status', 'active')
            ->where(function($query) use ($year, $m) {
                $firstDay = "$year-$m-01";
                $lastDay = date('Y-m-t', strtotime($firstDay));
                $query->whereBetween('start_date', [$firstDay, $lastDay])
                      ->orWhereBetween('end_date', [$firstDay, $lastDay])
                      ->orWhere(function($q) use ($firstDay, $lastDay) {
                          $q->where('start_date', '<=', $firstDay)
                            ->where('end_date', '>=', $lastDay);
                      });
            })->get();
        
        $holidayDates = [];
        foreach($holidays as $h) {
            $begin = new \DateTime($h->start_date);
            $end = new \DateTime($h->end_date);
            $end = $end->modify('+1 day'); 
            foreach(new \DatePeriod($begin, new \DateInterval('P1D') ,$end) as $date){
                if($date->format('m') == $m && $date->format('Y') == $year) {
                    $holidayDates[(int)$date->format('d')] = $h->title;
                }
            }
        }

        return view('student.attendance.report', compact('student', 'month', 'daysInMonth', 'attendances', 'holidayDates', 'presentCount', 'absentCount', 'lateCount', 'promotion'));
    }
}
