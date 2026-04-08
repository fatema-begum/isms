<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Employee;
use App\Models\AcademicClass;
use App\Models\AcademicSection;
use App\Models\AcademicSession;
use App\Models\AcademicSubject;
use App\Models\Exam;
use App\Models\ExamMarks; // Correct model name
use App\Models\ClassRoutine;
use App\Models\AcademicCalendar;
use App\Models\SiteSetting;
use App\Models\StudentAttendance;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ChatBotController extends Controller
{
    public function HandleAsk(Request $request)
    {
        $query = Str::lower($request->message);
        $response = "";
        $user = auth()->user();
        $student = null;
        $promotion = null;

        if ($user && $user->role == 'student') {
            $student = Student::where('user_auth_id', $user->id)->first();
            if ($student) {
                $promotion = \App\Models\PromotionStdRel::where('student_id', $student->id)
                    ->whereHas('academicSession', function($q){ $q->where('status', 'active'); })
                    ->with(['promotionToClass', 'promotionToSection', 'academicSession'])
                    ->first();
            }
        }

        // 0. Help / Menu
        if (Str::contains($query, ['help', 'menu', 'options', 'can you do', 'features'])) {
            if ($user->role == 'student') {
                $response = "I am your personal <b>Scholastic AI</b>! <br><br>" .
                            "• <b>My Profile</b>: Ask about your ID, parent info, or address.<br>" .
                            "• <b>My Results</b>: Ask for your latest exam marks or status.<br>" .
                            "• <b>My Routine</b>: Ask about your classes for today.<br>" .
                            "• <b>My Attendance</b>: Ask about your presence this month.<br>" .
                            "• <b>My Fees</b>: Ask about your pending balances or total paid.<br>" .
                            "• <b>Calendar</b>: Ask about upcoming holidays.<br><br>" .
                            "Try: <i>'What is my attendance status?'</i> or <i>'Show my routine'</i>";
            } else {
                $response = "I can guide you through virtually every part of <b>ISMS</b>! <br><br>" .
                            "• <b>Students & Enrollment</b>: Ask about counts or specific student lists.<br>" .
                            "• <b>Attendance</b>: Ask about today's attendance stats.<br>" .
                            "• <b>Employees</b>: Count of faculty members or lists.<br>" .
                            "• <b>Academic Details</b>: Sessions, Classes, Sections, or Subjects.<br>" .
                            "• <b>Exams & Results</b>: Recent exams, report card status.<br>" .
                            "• <b>School Calendar</b>: Upcoming holidays.<br>" .
                            "• <b>Settings</b>: School info, contact details, or profile management.<br>" .
                            "• <b>Routines</b>: Class schedules and timing.<br><br>" .
                            "Try: <i>'How many students are present today?'</i>";
            }
        }

        // 1. Student / My Profile related
        elseif (Str::contains($query, ['student', 'pupil', 'my profile', 'my info', 'parent', 'father', 'mother', 'about me', 'my id'])) {
            if ($user->role == 'student' && $student) {
                if (Str::contains($query, ['id', 'number'])) {
                    $response = "Your Student ID is <b>" . $student->student_id . "</b>.";
                } elseif (Str::contains($query, ['parent', 'father', 'mother'])) {
                    $response = "<b>Parent Records:</b><br>" .
                                "• Father: " . ($student->father_name ?? 'N/A') . "<br>" .
                                "• Mother: " . ($student->mother_name ?? 'N/A') . "<br>" .
                                "• Contact: " . ($student->father_phone_number ?? 'N/A');
                } else {
                    $response = "<b>Your Profile Summary:</b><br>" .
                                "• Name: <b>" . $student->student_name . "</b><br>" .
                                "• DOB: " . (\Carbon\Carbon::parse($student->date_of_birth)->format('d M, Y')) . "<br>" .
                                "• Blood Group: " . ($student->blood_group ?? 'N/A') . "<br>" .
                                "• Address: " . ($student->present_address ?? 'N/A');
                }
            } else {
                if (Str::contains($query, ['count', 'how many', 'total'])) {
                    $count = Student::count();
                    $response = "There are currently <b>$count</b> students enrolled in our system.";
                } elseif (Str::contains($query, ['list', 'show', 'all'])) {
                    $students = Student::latest()->take(5)->get();
                    $response = "Here are some recent student enrollments:<br><ul>";
                    foreach($students as $s) {
                        $response .= "<li>• " . $s->student_name . " (" . $s->student_id . ")</li>";
                    }
                    $response .= "</ul>";
                } else {
                    $response = "I can access student counts, enrollment lists, or verify specific records. What would you like to know?";
                }
            }
        }

        // 2. Attendance related
        elseif (Str::contains($query, ['attendance', 'present', 'absent', 'late ', 'presence'])) {
            if ($user->role == 'student' && $student) {
                $monthStart = \Carbon\Carbon::now()->startOfMonth()->toDateString();
                $monthEnd = \Carbon\Carbon::now()->endOfMonth()->toDateString();
                $attendance = \App\Models\StudentAttendance::where('student_id', $student->id)
                    ->whereBetween('date', [$monthStart, $monthEnd])
                    ->get();
                $present = $attendance->where('attend_status', 'Present')->count();
                $absent = $attendance->where('attend_status', 'Absent')->count();
                $late = $attendance->where('attend_status', 'Late')->count();

                $response = "<b>Your Attendance (" . date('F') . "):</b><br>" .
                            "• Present: <b class='text-emerald-600'>$present</b> days<br>" .
                            "• Absent: <b class='text-error'>$absent</b> days<br>" .
                            "• Late: <b class='text-orange-500'>$late</b> days<br><br>" .
                            "Keep it up! Consistency is the key to success.";
            } else {
                $today = date('Y-m-d');
                $present = StudentAttendance::where('date', $today)->where('attend_status', 'Present')->count();
                $absent = StudentAttendance::where('date', $today)->where('attend_status', 'Absent')->count();
                $late = StudentAttendance::where('date', $today)->where('attend_status', 'Late')->count();
                
                if (($present+$absent+$late) > 0) {
                    $response = "<b>Today's Institutional Attendance:</b><br>" .
                                "• Present: <b class='text-emerald-600'>$present</b><br>" .
                                "• Absent: <b class='text-error'>$absent</b><br>" .
                                "• Late: <b class='text-orange-500'>$late</b>";
                } else {
                    $response = "Attendance records for today haven't been finalized yet.";
                }
            }
        }

        // 3. Results / Exams
        elseif (Str::contains($query, ['result', 'mark', 'exam', 'grade', 'my score', 'test'])) {
            if ($user->role == 'student' && $student) {
                $marks = \App\Models\ExamMarks::with(['subject', 'exam'])
                    ->where('student_id', $student->id)
                    ->latest()
                    ->take(3)
                    ->get();
                if ($marks->count() > 0) {
                    $response = "<b>Your Latest Results:</b><br><ul class='mt-2 space-y-2'>";
                    foreach($marks as $m) {
                        $response .= "<li class='text-xs'>• <b>" . $m->exam->exam_name . "</b>: " . $m->subject->subject_name . " → <b class='text-primary'>" . $m->total_marks . "</b></li>";
                    }
                    $response .= "</ul><br>Check <b>Performance Records</b> for your full report card.";
                } else {
                    $response = "No exam marks have been recorded for your profile in the current session yet.";
                }
            } else {
                $exams = Exam::latest()->take(3)->get();
                $response = "<b>Academic Assessments:</b> " . $exams->pluck('exam_name')->implode(', ') . ". You can manage results in the <b>Exam</b> module.";
            }
        }

        // 4. Routine / Schedule
        elseif (Str::contains($query, ['routine', 'schedule', 'timetable', 'class today', 'my class'])) {
            if ($user->role == 'student' && $promotion) {
                $day = \Carbon\Carbon::now()->format('l');
                $routines = ClassRoutine::with(['classRoutineSubject', 'classRoutineTeacher'])
                    ->where('class_id', $promotion->class_id)
                    ->where('section_id', $promotion->section_id)
                    ->where('session_id', $promotion->academic_session_id)
                    ->where('class_day', $day)
                    ->orderBy('class_start_time', 'asc')
                    ->get();
                
                if ($routines->count() > 0) {
                    $response = "<b>Your Schedule for " . $day . ":</b><br><ul class='mt-2 space-y-2'>";
                    foreach($routines as $r) {
                        $time = \Carbon\Carbon::parse($r->class_start_time)->format('h:i A');
                        $response .= "<li class='text-xs'>• <b>" . $time . "</b>: " . $r->classRoutineSubject->subject_name . " (Room " . $r->room_no . ")</li>";
                    }
                    $response .= "</ul>";
                } else {
                    $response = "You have no classes scheduled for today. It might be a weekend or a holiday!";
                }
            } elseif ($user->role == 'teacher') {
                $teacher = Employee::where('emp_user_id', $user->id)->first();
                if ($teacher) {
                    $routines = ClassRoutine::with(['classRoutineClass', 'classRoutineSection', 'classRoutineSubject'])
                        ->where('teacher_id', $teacher->id)
                        ->whereHas('academicSession', function($q) { $q->where('status', 'active'); })
                        ->get()
                        ->sortBy(function($r) {
                            $days = ['Monday'=>1, 'Tuesday'=>2, 'Wednesday'=>3, 'Thursday'=>4, 'Friday'=>5, 'Saturday'=>6, 'Sunday'=>7];
                            return $days[$r->class_day] ?? 8;
                        });
                        
                    if ($routines->count() > 0) {
                        $response = "<b>Your Faculty Routine:</b><br><ul class='mt-2 space-y-2'>";
                        foreach($routines->take(4) as $r) {
                            $timeStr = \Carbon\Carbon::parse($r->class_start_time)->format('h:i A');
                            $response .= "<li class='text-xs'>• <b>" . $r->class_day . "</b>: " . $r->classRoutineClass->class_name . " → " . $r->classRoutineSubject->subject_name . " @ " . $timeStr . "</li>";
                        }
                        $response .= "</ul>";
                    } else {
                        $response = "You have no assigned classes in the current active session.";
                    }
                }
            } else {
                $response = "Institutional routines can be managed under <b>Academic -> Class Routine</b>.";
            }
        }

        // 5. Fees / Payments
        elseif (Str::contains($query, ['fee', 'payment', 'due', 'balance', 'my bill', 'paid'])) {
            if ($user->role == 'student' && $student) {
                $total = \App\Models\StudentFee::where('student_id', $student->id)->sum('total_amount');
                $paid = \App\Models\StudentFee::where('student_id', $student->id)->sum('paid_amount');
                $due = \App\Models\StudentFee::where('student_id', $student->id)->sum('due_amount');

                $response = "<b>Your Financial Status:</b><br>" .
                            "• Total Payable: <b>৳" . number_format($total, 2) . "</b><br>" .
                            "• Total Paid: <b class='text-emerald-600'>৳" . number_format($paid, 2) . "</b><br>" .
                            "• Outstanding Due: <b class='text-error'>৳" . number_format($due, 2) . "</b><br><br>" .
                            "You can pay or check history in the <b>Fees & Payments</b> section.";
            } else {
                $response = "Fee categories and student payments are managed in the <b>Fees</b> module.";
            }
        }

        // 6. Calendar / Holiday
        elseif (Str::contains($query, ['holiday', 'calendar', 'off day', 'event'])) {
            $upcoming = AcademicCalendar::where('start_date', '>=', now())
                ->where('status', 'active')
                ->orderBy('start_date', 'asc')
                ->take(3)->get();
            if ($upcoming->count() > 0) {
                $response = "<b>Upcoming Institutional Events:</b><br><ul>";
                foreach($upcoming as $h) {
                    $response .= "<li>• " . $h->title . " (" . \Carbon\Carbon::parse($h->start_date)->format('d M') . ")</li>";
                }
                $response .= "</ul>";
            } else {
                $response = "No upcoming holidays currently listed.";
            }
        }

        // 8. Site Settings / Institution
        elseif (Str::contains($query, ['about', 'school', 'institution', 'address', 'contact', 'email'])) {
            $setting = SiteSetting::first();
            if ($setting) {
                $response = "<b>Institutional Metadata:</b><br>" .
                            "• Name: <b>" . $setting->institution_name . "</b><br>" .
                            "• Contact: " . $setting->contact . "<br>" .
                            "• Address: " . $setting->address;
            } else {
                $response = "I can display institutional contact details once they are configured in Settings.";
            }
        }

        // Default
        if (empty($response)) {
            $response = "I'm your <b>ISMS Hub</b>! You can ask me about your Profile, Results, Classes, Attendance, or Fees. <br><br><i>Tip: Type 'help' to see my full capabilities!</i>";
        }

        return response()->json(['response' => $response]);
    }
}
