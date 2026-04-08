<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicClass;
use App\Models\AcademicSection;
use App\Models\AcademicSession;
use App\Models\Exam;
use App\Models\ExamMarks;
use App\Models\User;
use App\Models\Student;
use App\Models\PromotionStdRel;
use App\Models\AcademicSubject;
use App\Models\Employee;
use App\Models\ClassRoutine;
use App\Models\ExamMarksDistribution;
use App\Models\ExamGrading;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use Auth;
use DB;
use Route;

class ExamMarksController extends Controller
{
    //Add Exam Marks by Super Admin
    public function AddExamMarks()
    {
        $allExam = Exam::all();
        $acClass = AcademicClass::all();

        return view('superadmin.exam_marks.add_exam_marks', compact('allExam','acClass'));
    }
    
    //Add Exam Marks Teachers
    public function AddExamMarksUU()
    {
        $user = Auth::user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first(); 
        
        if (!$teacher) {
            return back()->with('error', 'Teacher profile not found.');
        }

        $teacherId = $teacher->id;
        $allExam = Exam::all();
        
        // Get active class schedules for the logged-in teacher where the session is active
        $authClass = ClassRoutine::where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })->get();
            
        // Get distinct classes from the filtered schedules
        $classIds = $authClass->pluck('class_id')->unique();
        $acClass = AcademicClass::whereIn('id', $classIds)->get();

        return view('teacher.exam_marks.add_exam_marks', compact('allExam','acClass'));
    }
    
    
    
    public function getStudentsForAddExamMarks(Request $request)
    {
        // Step 1: Get Active Session
        $activeSession = AcademicSession::where('status', 'active')
            ->first();
    
        if (!$activeSession) {
            return back()->with('error', 'No active session found.');
        }
    
        $activeSessionId = $activeSession->id;
    
        $studentsRel = PromotionStdRel::where('academic_session_id', $activeSessionId)
            ->where('class_id', $request->class_id)
            ->when($request->filled('section_id'), function ($q) use ($request) {
                $q->where('section_id', $request->section_id);
            })
            ->where('status', "active")
            ->get();
    
        // Step 3: Get Student Details
        $studentDetails = Student::whereIn('id', $studentsRel->pluck('student_id'))
            ->get(['id','student_id', 'student_name', 'student_image']);
    
        // Step 4: Attach relation_id + marks
        $studentsandRel = $studentDetails->map(function ($student) use ($studentsRel, $request) {
            $relation = $studentsRel->where('student_id', $student->id)->first();
            
            $student->relation_id = $relation ? $relation->id : null;
    
            // Existing marks for this student (JSON field marks_obtained)
            $examMarks = ExamMarks::where('promotion_std_relation_id', $student->relation_id)
                ->where('exam_id', $request->exam_id)
                ->where('subject_id', $request->subject_id)
                ->first();
    
            $student->marks_obtained = $examMarks ? json_decode($examMarks->marks_obtained, true) : [];
    
            return $student;
        });
    
        // Step 5: Marks Distribution (for dynamic inputs)
        $marksDistributions = ExamMarksDistribution::all();
    
        // Additional Info for View
        $className   = AcademicClass::find($request->class_id)?->class_name;
        $sectionName = AcademicSection::find($request->section_id)?->section_name;
        $examName    = Exam::find($request->exam_id)?->exam_name;
        $subjectName = AcademicSubject::find($request->subject_id)?->subject_name;
    
        // Exams for dropdown
        $allExam = Exam::all();
    
        // Teacher-specific filters (Validation for assigned classes/subjects)
        if (Route::currentRouteName() == 'teacher.get.students.for.add.exam.marks') {
            $user = Auth::user()->id;
            $teacher = Employee::where('emp_user_id', $user)->first();
            $teacherId = $teacher->id;
    
            $authClass = ClassRoutine::where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })->get();
    
            // Validate if the teacher is actually assigned to this class, section, and subject
            $isAssigned = $authClass->where('class_id', $request->class_id)
                                   ->where('section_id', $request->section_id)
                                   ->where('subject_id', $request->subject_id)
                                   ->first();

            if (!$isAssigned) {
                return back()->with('error', 'Unauthorized: You are not assigned to this Class/Subject combination.');
            }

            $classIds = $authClass->pluck('class_id')->unique();
            $acClass  = AcademicClass::whereIn('id', $classIds)->get();
        } else {
            $acClass = AcademicClass::all();
        }
    
        return view(
            Route::currentRouteName() == 'superadmin.get.students.for.add.exam.marks'
                ? 'superadmin.exam_marks.add_exam_marks'
                : 'teacher.exam_marks.add_exam_marks',
            compact(
                'studentsandRel',
                'allExam',
                'acClass',
                'className',
                'sectionName',
                'examName',
                'subjectName',
                'marksDistributions',
                'request'
            )
        );
    }

    
    public function StoreExamMarks(Request $request)
    {
        $request->validate([
            'marksData' => 'required|array',
        ]);
    
        foreach ($request->marksData as $studentData) {
            $promotionRelId = $studentData['promotion_std_relation_id'];
            $examId         = $studentData['exam_id'];
            $subjectId      = $studentData['subject_id'];
    
            // Get student_id from relation
            $relation = PromotionStdRel::find($promotionRelId);
            if (!$relation) {
                continue;
            }
            $studentId = $relation->student_id;
    
            // Collect marks as array
            $marksArray = [];
            $totalMarks = 0;
    
            if (isset($studentData['marks_obtained'])) {
                foreach ($studentData['marks_obtained'] as $distId => $obtained) {
                    $obtained = $obtained ?? 0;
                    $marksArray[$distId] = $obtained;
                    $totalMarks += $obtained;
                }
            }
    
            // Save as JSON in marks_obtained field
            ExamMarks::updateOrCreate(
                [
                    'promotion_std_relation_id' => $promotionRelId,
                    'student_id'              => $studentId,
                    'exam_id'                 => $examId,
                    'subject_id'              => $subjectId,
                ],
                [
                    'marks_obtained' => json_encode($marksArray),
                    'total_marks'    => $totalMarks,
                ]
            );
        }
        
        $notification = [
            'message' => 'Marks submitted successfully.',
            'alert-type' => 'success',
        ];
        
        
        if (Route::currentRouteName() == 'teacher.get.students.for.add.exam.marks') {
            return redirect()->route('teacher.add.exam.marks')->with($notification);
        } else {
            return redirect()->route('superadmin.add.exam.marks')->with($notification);
        }
    }

    public function ExamReport()
    {
        $allExam = Exam::all();
        $acSession = AcademicSession::all();
        $acClass = AcademicClass::all();

        return view('superadmin.exam_marks.report_card', compact('allExam', 'acSession', 'acClass'));
    }

    public function getExamReportCard(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'class_id' => 'required',
            'exam_id' => 'required'
        ]);

        $allExam = Exam::all();
        $acSession = AcademicSession::all();
        $acClass = AcademicClass::all();

        $sessionId = $request->session_id;
        $classId = $request->class_id;
        $sectionId = $request->section_id;
        $examId = $request->exam_id;

        $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->when($sectionId, function($q) use ($sectionId) {
                $q->where('section_id', $sectionId);
            })->where('status', 'active')->get();

        $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
        
        $marksDistributions = ExamMarksDistribution::all();
        $examGradings = ExamGrading::orderBy('mark_form', 'desc')->get();
        
        $subjects = AcademicSubject::where('class_id', $classId)->get();

        foreach ($students as $student) {
            $relation = $studentsRel->where('student_id', $student->id)->first();
            $student->relation_id = $relation->id;
            
            $marks = ExamMarks::where('promotion_std_relation_id', $relation->id)
                ->where('exam_id', $examId)
                ->get();
            
            $studentMarks = [];
            $totalMarksObtained = 0;
            $totalGradePoints = 0;
            $passCount = 0;
            $failCount = 0;
            $totalSubjects = $subjects->count();

            foreach ($subjects as $subject) {
                $subMark = $marks->where('subject_id', $subject->id)->first();
                if ($subMark) {
                    $jsonMarks = json_decode($subMark->marks_obtained, true) ?? []; 
                    
                    $grade = $examGradings->first(function ($g) use ($subMark) {
                        return $subMark->total_marks >= $g->mark_form && $subMark->total_marks <= $g->mark_upto;
                    });

                    $studentMarks[$subject->id] = [
                        'details' => $jsonMarks,
                        'total' => $subMark->total_marks,
                        'grade_name' => $grade ? $grade->grade_name : 'F',
                        'grade_point' => $grade ? $grade->grade_point : 0,
                        'result_note' => $grade ? $grade->result_note : 'Fail'
                    ];

                    $totalMarksObtained += $subMark->total_marks;
                    $totalGradePoints += $grade ? $grade->grade_point : 0;
                    
                    if($grade && strtolower($grade->grade_name) != 'f') {
                        $passCount++;
                    } else {
                        $failCount++;
                    }
                } else {
                    $studentMarks[$subject->id] = [
                        'details' => [],
                        'total' => 0,
                        'grade_name' => 'F',
                        'grade_point' => 0,
                        'result_note' => 'Fail'
                    ];
                    $failCount++;
                }
            }
            $student->subject_marks = $studentMarks;
            $student->final_total = $totalMarksObtained;
            $student->average_marks = $totalSubjects > 0 ? round($totalMarksObtained / $totalSubjects, 2) : 0;
            
            $finalGrade = $examGradings->first(function ($g) use ($student) {
                return $student->average_marks >= $g->mark_form && $student->average_marks <= $g->mark_upto;
            });
            
            if ($failCount > 0) {
                $student->final_grade = 'F';
                $student->final_point = '0.00';
                $student->final_comment = 'Fail';
            } else {
                $student->final_grade = $finalGrade ? $finalGrade->grade_name : 'F';
                $student->final_point = $totalSubjects > 0 ? number_format($totalGradePoints / $totalSubjects, 2) : '0.00';
                $student->final_comment = $finalGrade ? $finalGrade->result_note : 'Fail';
            }
        }

        $sessionName = AcademicSession::find($sessionId)->session_name ?? '';
        $className = AcademicClass::find($classId)->class_name ?? '';
        $sectionName = AcademicSection::find($sectionId)->section_name ?? '';
        $examName = Exam::find($examId)->exam_name ?? '';

        return view('superadmin.exam_marks.report_card', compact(
            'allExam', 'acSession', 'acClass', 'students', 'marksDistributions', 'subjects',
            'sessionName', 'className', 'sectionName', 'examName', 'request', 'examGradings'
        ));
    }

    public function ExamTabulation()
    {
        $allExam = Exam::all();
        $acSession = AcademicSession::all();
        $acClass = AcademicClass::all();

        return view('superadmin.exam_marks.tabulation', compact('allExam', 'acSession', 'acClass'));
    }

    public function getExamTabulation(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'class_id' => 'required',
            'exam_id' => 'required'
        ]);

        $allExam = Exam::all();
        $acSession = AcademicSession::all();
        $acClass = AcademicClass::all();

        $sessionId = $request->session_id;
        $classId = $request->class_id;
        $sectionId = $request->section_id;
        $examId = $request->exam_id;

        $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->when($sectionId, function($q) use ($sectionId) {
                $q->where('section_id', $sectionId);
            })->where('status', 'active')->get();

        $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
        
        $marksDistributions = ExamMarksDistribution::all();
        $examGradings = ExamGrading::orderBy('mark_form', 'desc')->get();
        
        $subjects = AcademicSubject::where('class_id', $classId)->get();

        foreach ($students as $student) {
            $relation = $studentsRel->where('student_id', $student->id)->first();
            $student->relation_id = $relation->id;
            
            $marks = ExamMarks::where('promotion_std_relation_id', $relation->id)
                ->where('exam_id', $examId)
                ->get();
            
            $studentMarks = [];
            $totalMarksObtained = 0;
            $totalGradePoints = 0;
            $passCount = 0;
            $failCount = 0;
            $totalSubjects = $subjects->count();

            foreach ($subjects as $subject) {
                $subMark = $marks->where('subject_id', $subject->id)->first();
                if ($subMark) {
                    $jsonMarks = json_decode($subMark->marks_obtained, true) ?? []; 
                    
                    $grade = $examGradings->first(function ($g) use ($subMark) {
                        return $subMark->total_marks >= $g->mark_form && $subMark->total_marks <= $g->mark_upto;
                    });

                    $studentMarks[$subject->id] = [
                        'details' => $jsonMarks,
                        'total' => $subMark->total_marks,
                        'grade_name' => $grade ? $grade->grade_name : 'F',
                        'grade_point' => $grade ? $grade->grade_point : 0,
                        'result_note' => $grade ? $grade->result_note : 'Fail'
                    ];

                    $totalMarksObtained += $subMark->total_marks;
                    $totalGradePoints += $grade ? $grade->grade_point : 0;
                    
                    if($grade && strtolower($grade->grade_name) != 'f') {
                        $passCount++;
                    } else {
                        $failCount++;
                    }
                } else {
                    $studentMarks[$subject->id] = [
                        'details' => [],
                        'total' => 0,
                        'grade_name' => 'F',
                        'grade_point' => 0,
                        'result_note' => 'Fail'
                    ];
                    $failCount++;
                }
            }
            $student->subject_marks = $studentMarks;
            $student->final_total = $totalMarksObtained;
            $student->average_marks = $totalSubjects > 0 ? round($totalMarksObtained / $totalSubjects, 2) : 0;
            
            $finalGrade = $examGradings->first(function ($g) use ($student) {
                return $student->average_marks >= $g->mark_form && $student->average_marks <= $g->mark_upto;
            });
            
            if ($failCount > 0) {
                $student->final_grade = 'F';
                $student->final_point = '0.00';
                $student->final_comment = 'Fail';
            } else {
                $student->final_grade = $finalGrade ? $finalGrade->grade_name : 'F';
                $student->final_point = $totalSubjects > 0 ? number_format($totalGradePoints / $totalSubjects, 2) : '0.00';
                $student->final_comment = $finalGrade ? $finalGrade->result_note : 'Fail';
            }
        }

        $sessionName = AcademicSession::find($sessionId)->session_name ?? '';
        $className = AcademicClass::find($classId)->class_name ?? '';
        $sectionName = AcademicSection::find($sectionId)->section_name ?? 'All Sections';
        $examName = Exam::find($examId)->exam_name ?? '';

        return view('superadmin.exam_marks.tabulation', compact(
            'allExam', 'acSession', 'acClass', 'students', 'marksDistributions', 'subjects',
            'sessionName', 'className', 'sectionName', 'examName', 'request', 'examGradings'
        ));
    }

    // Teacher Exam Report Card
    public function TeacherExamReport()
    {
        $allExam = Exam::all();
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

        return view('teacher.reports.report_card', compact('allExam', 'acSession', 'acClass'));
    }

    public function getTeacherExamReportCard(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'class_id' => 'required',
            'section_id' => 'required',
            'exam_id' => 'required'
        ]);

        // Validation for Teacher Authority
        $user = Auth::user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first();
        $teacherId = $teacher->id;

        $isAssigned = ClassRoutine::where('teacher_id', $teacherId)
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->first();

        if (!$isAssigned) {
            return back()->with('error', 'Unauthorized access to this class section.');
        }

        $allExam = Exam::all();
        $acSession = AcademicSession::all();
        
        // Re-filter acClass for the view
        $authClass = ClassRoutine::where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })->get();
        $classIds = $authClass->pluck('class_id')->unique();
        $acClass = AcademicClass::whereIn('id', $classIds)->get();

        $sessionId = $request->session_id;
        $classId = $request->class_id;
        $sectionId = $request->section_id;
        $examId = $request->exam_id;

        $studentsRel = PromotionStdRel::where('academic_session_id', $sessionId)
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('status', 'active')->get();

        $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
        
        $marksDistributions = ExamMarksDistribution::all();
        $examGradings = ExamGrading::orderBy('mark_form', 'desc')->get();
        
        $subjects = AcademicSubject::where('class_id', $classId)->get();

        foreach ($students as $student) {
            $relation = $studentsRel->where('student_id', $student->id)->first();
            $student->relation_id = $relation->id;
            
            $marks = ExamMarks::where('promotion_std_relation_id', $relation->id)
                ->where('exam_id', $examId)
                ->get();
            
            $studentMarks = [];
            $totalMarksObtained = 0;
            $passCount = 0;
            $failCount = 0;
            $totalSubjects = $subjects->count();

            foreach ($subjects as $subject) {
                $subMark = $marks->where('subject_id', $subject->id)->first();
                if ($subMark) {
                    $jsonMarks = json_decode($subMark->marks_obtained, true) ?? []; 
                    
                    $grade = $examGradings->first(function ($g) use ($subMark) {
                        return $subMark->total_marks >= $g->mark_form && $subMark->total_marks <= $g->mark_upto;
                    });

                    $studentMarks[$subject->id] = [
                        'details' => $jsonMarks,
                        'total' => $subMark->total_marks,
                        'grade_name' => $grade ? $grade->grade_name : 'F',
                        'grade_point' => $grade ? $grade->grade_point : 0,
                        'result_note' => $grade ? $grade->result_note : 'Fail'
                    ];

                    $totalMarksObtained += $subMark->total_marks;
                    $totalGradePoints += $grade ? $grade->grade_point : 0;
                    
                    if($grade && strtolower($grade->grade_name) != 'f') {
                        $passCount++;
                    } else {
                        $failCount++;
                    }
                } else {
                    $studentMarks[$subject->id] = [
                        'details' => [],
                        'total' => 0,
                        'grade_name' => 'F',
                        'grade_point' => 0,
                        'result_note' => 'Fail'
                    ];
                    $failCount++;
                }
            }
            $student->subject_marks = $studentMarks;
            $student->final_total = $totalMarksObtained;
            $student->average_marks = $totalSubjects > 0 ? round($totalMarksObtained / $totalSubjects, 2) : 0;
            
            $finalGrade = $examGradings->first(function ($g) use ($student) {
                return $student->average_marks >= $g->mark_form && $student->average_marks <= $g->mark_upto;
            });
            
            if ($failCount > 0) {
                $student->final_grade = 'F';
                $student->final_point = '0.00';
                $student->final_comment = 'Fail';
            } else {
                $student->final_grade = $finalGrade ? $finalGrade->grade_name : 'F';
                $student->final_point = $totalSubjects > 0 ? number_format($totalGradePoints / $totalSubjects, 2) : '0.00';
                $student->final_comment = $finalGrade ? $finalGrade->result_note : 'Fail';
            }
        }

        $sessionName = AcademicSession::find($sessionId)->session_name ?? '';
        $className = AcademicClass::find($classId)->class_name ?? '';
        $sectionName = AcademicSection::find($sectionId)->section_name ?? '';
        $examName = Exam::find($examId)->exam_name ?? '';

        return view('teacher.reports.report_card', compact(
            'allExam', 'acSession', 'acClass', 'students', 'marksDistributions', 'subjects',
            'sessionName', 'className', 'sectionName', 'examName', 'request', 'examGradings'
        ));
    }

    public function StudentExamResults(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('user_auth_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->back()->with(['message' => 'Student record not found.', 'alert-type' => 'error']);
        }

        // Get all academic sessions where this student was promoted
        $query = PromotionStdRel::where('student_id', $student->id)
            ->with(['academicSession', 'promotionToClass', 'promotionToSection'])
            ->latest();

        if ($request->session_id) {
            $query->where('academic_session_id', $request->session_id);
        }

        $promotions = $query->get();
        $allExam = Exam::all();
        $allSessions = AcademicSession::latest()->get();

        return view('student.exam.results', compact('promotions', 'allExam', 'student', 'allSessions'));
    }

    public function StudentReportCard(Request $request)
    {
        $request->validate([
            'promotion_id' => 'required',
            'exam_id' => 'required'
        ]);

        $promotion = PromotionStdRel::findOrFail($request->promotion_id);
        $student = Student::findOrFail($promotion->student_id);
        
        // Ensure the logged in user owns this profile
        if ($student->user_auth_id != auth()->id()) {
            abort(403);
        }

        $examId = $request->exam_id;
        $classId = $promotion->class_id;
        
        $subjects = AcademicSubject::where('class_id', $classId)->get();
        $marksDistributions = ExamMarksDistribution::all();
        $examGradings = ExamGrading::orderBy('mark_form', 'desc')->get();
        
        $marks = ExamMarks::where('promotion_std_relation_id', $promotion->id)
            ->where('exam_id', $examId)
            ->get();

        $studentMarks = [];
        $totalMarksObtained = 0;
        $totalGradePoints = 0;
        $failCount = 0;
        $totalSubjects = $subjects->count();

        foreach ($subjects as $subject) {
            $subMark = $marks->where('subject_id', $subject->id)->first();
            if ($subMark) {
                $jsonMarks = json_decode($subMark->marks_obtained, true) ?? []; 
                $grade = $examGradings->first(function ($g) use ($subMark) {
                    return $subMark->total_marks >= $g->mark_form && $subMark->total_marks <= $g->mark_upto;
                });

                $studentMarks[$subject->id] = [
                    'details' => $jsonMarks,
                    'total' => $subMark->total_marks,
                    'grade_name' => $grade ? $grade->grade_name : 'F',
                    'grade_point' => $grade ? $grade->grade_point : 0,
                    'result_note' => $grade ? $grade->result_note : 'Fail'
                ];
                $totalMarksObtained += $subMark->total_marks;
                $totalGradePoints += $grade ? $grade->grade_point : 0;
                if (!$grade || strtolower($grade->grade_name) == 'f') $failCount++;
            } else {
                $studentMarks[$subject->id] = ['details' => [], 'total' => 0, 'grade_name' => 'F', 'grade_point' => 0, 'result_note' => 'Fail'];
                $failCount++;
            }
        }

        $averageMarks = $totalSubjects > 0 ? round($totalMarksObtained / $totalSubjects, 2) : 0;
        $finalGradeData = $examGradings->first(function ($g) use ($averageMarks) {
            return $averageMarks >= $g->mark_form && $averageMarks <= $g->mark_upto;
        });

        $finalResult = [
            'total_marks' => $totalMarksObtained,
            'average' => $averageMarks,
            'gpa' => $totalSubjects > 0 ? number_format($totalGradePoints / $totalSubjects, 2) : '0.00',
            'grade' => ($failCount > 0) ? 'F' : ($finalGradeData ? $finalGradeData->grade_name : 'F'),
            'comment' => ($failCount > 0) ? 'Fail' : ($finalGradeData ? $finalGradeData->result_note : 'Fail')
        ];

        $exam = Exam::find($examId);
        $session = AcademicSession::find($promotion->academic_session_id);
        $class = AcademicClass::find($classId);
        $section = AcademicSection::find($promotion->section_id);
        $setting = \App\Models\SiteSetting::first();

        return view('student.exam.report_card_view', compact(
            'student', 'promotion', 'subjects', 'marksDistributions', 
            'studentMarks', 'finalResult', 'exam', 'session', 'class', 'section', 'examGradings', 'setting'
        ));
    }
}
