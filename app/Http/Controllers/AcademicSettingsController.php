<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicSession;
use App\Models\AcademicClass;
use App\Models\AcademicSection;
use App\Models\AcademicSubject;
use App\Models\ClassRoutine;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use Illuminate\Database\QueryException;

class AcademicSettingsController extends Controller
{
    
    // Academic Class Methods
    public function AcademicClass()
    {
        $academic_classes = AcademicClass::all();
        return view('superadmin.academic_settings.academic_classes', compact('academic_classes'));
    }

    public function AcademicClassStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'class_name' => 'required|string|max:255',
            'class_code' => 'required|string|max:255',
        ]);

        // Store the academic class (this is just a placeholder, implement your own logic)
        AcademicClass::create([
            'class_name' => $request->class_name,
            'class_code' => $request->class_code,
        ]);

        $notification = array(
    		'message' => 'Academic Class Created Successfully',
    		'alert-type' => 'success',
    	);

    	return redirect()->route('superadmin.academic.class')->with($notification);
    }

    public function AcademicClassEdit($id)
    {
        $aclassEdit = AcademicClass::findOrFail($id);
        $academic_classes = AcademicClass::all();
        return view('superadmin.academic_settings.academic_classes', compact('aclassEdit', 'academic_classes'));
    }

    public function AcademicClassUpdate(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'class_name' => 'required|string|max:255',
            'class_code' => 'required|string|max:255',
        ]);

        // Update the academic class
        $academic_class = AcademicClass::findOrFail($id);
        $academic_class->update([
            'class_name' => $request->class_name,
            'class_code' => $request->class_code,
        ]);

        $notification = array(
    		'message' => 'Academic Class Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.class')->with($notification);
    }

    public function AcademicClassDestroy($id)
    {
        $academic_class = AcademicClass::findOrFail($id);
        $academic_class->delete();

        $notification = array(
    		'message' => 'Academic Class Deleted Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.class')->with($notification);
    }

    // Academic Section Methods
    public function AcademicSection(Request $request)
    {
        $class_id = $request->get('class_id');
        if($class_id){
            $academic_sections = AcademicSection::where('class_id', $class_id)->get();
        } else {
            $academic_sections = AcademicSection::all();
        }
        $academic_classes = AcademicClass::all();
        return view('superadmin.academic_settings.academic_sections', compact('academic_sections', 'academic_classes'));
    }

    public function AcademicSectionStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'section_name' => 'required|string|max:255',
            'class_id' => 'required|exists:academic_classes,id',
        ]);

        // Store the academic section
        AcademicSection::create([
            'section_name' => $request->section_name,
            'class_id' => $request->class_id,
        ]);

        $notification = array(
    		'message' => 'Academic Section Created Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.section')->with($notification);
    }

    public function AcademicSectionEdit($id)
    {
        $sectionEdit = AcademicSection::findOrFail($id);
        $academic_sections = AcademicSection::all();
        $academic_classes = AcademicClass::all();
        return view('superadmin.academic_settings.academic_sections', compact('sectionEdit', 'academic_sections', 'academic_classes'));
    }

    public function AcademicSectionUpdate(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'section_name' => 'required|string|max:255',
            'class_id' => 'required|exists:academic_classes,id',
        ]);

        // Update the academic section
        $academic_section = AcademicSection::findOrFail($id);
        $academic_section->update([
            'section_name' => $request->section_name,
            'class_id' => $request->class_id,
        ]);

        $notification = array(
    		'message' => 'Academic Section Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.section')->with($notification);
    }

    public function AcademicSectionDestroy($id)
    {
        $academic_section = AcademicSection::findOrFail($id);
        $academic_section->delete();

        $notification = array(
    		'message' => 'Academic Section Deleted Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.section')->with($notification);
    }

    // Academic Subject Methods
    public function AcademicSubject(Request $request)
    {
        $class_id = $request->get('class_id');
        if($class_id){
            $academic_subjects = AcademicSubject::where('class_id', $class_id)->get();
        } else {
            $academic_subjects = AcademicSubject::all();
        }
        $academic_classes = AcademicClass::all();
        return view('superadmin.academic_settings.academic_subjects', compact('academic_subjects', 'academic_classes'));
    }

    public function AcademicSubjectStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|max:255|unique:academic_subjects',
            'subject_pass_marks' => 'required|string|max:255',
            'subject_full_marks' => 'required|string|max:255',
            'class_id' => 'required|exists:academic_classes,id',
        ]);

        // Store the academic subject
        AcademicSubject::create([
            'subject_name' => $request->subject_name,
            'subject_code' => $request->subject_code,
            'subject_pass_marks' => $request->subject_pass_marks,
            'subject_full_marks' => $request->subject_full_marks,
            'class_id' => $request->class_id,
        ]);

        $notification = array(
    		'message' => 'Academic Subject Created Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.subject')->with($notification);
    }

    public function AcademicSubjectEdit($id)
    {
        $subjectEdit = AcademicSubject::findOrFail($id);
        $academic_subjects = AcademicSubject::all();
        $academic_classes = AcademicClass::all();
        return view('superadmin.academic_settings.academic_subjects', compact('subjectEdit', 'academic_subjects', 'academic_classes'));
    }

    public function AcademicSubjectUpdate(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|max:255|unique:academic_subjects,subject_code,' . $id,
            'subject_pass_marks' => 'required|string|max:255',
            'subject_full_marks' => 'required|string|max:255',
            'class_id' => 'required|exists:academic_classes,id',
        ]);

        // Update the academic subject
        $academic_subject = AcademicSubject::findOrFail($id);
        $academic_subject->update([
            'subject_name' => $request->subject_name,
            'subject_code' => $request->subject_code,
            'subject_pass_marks' => $request->subject_pass_marks,
            'subject_full_marks' => $request->subject_full_marks,
            'class_id' => $request->class_id,
        ]);

        $notification = array(
    		'message' => 'Academic Subject Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.subject')->with($notification);
    }

    public function AcademicSubjectDestroy($id)
    {
        $academic_subject = AcademicSubject::findOrFail($id);
        $academic_subject->delete();

        $notification = array(
    		'message' => 'Academic Subject Deleted Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.academic.subject')->with($notification);
    }

    /*================GET SECTIONS===================*/
    public function getSections($class_id)
    {
        if (auth()->user()->role == 'teacher') {
            $user = auth()->user()->id;
            $teacher = Employee::where('emp_user_id', $user)->first();
            $teacherId = $teacher->id;

            $sections = ClassRoutine::with(['classRoutineSection'])
                ->where('class_id', $class_id)
                ->where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })
                ->get()
                ->pluck('classRoutineSection')
                ->whereNotNull()
                ->unique('id')
                ->values();
        } else {
            $sections = AcademicSection::where('class_id', $class_id)->get();
        }

        return response()->json($sections);
    }
    /*================GET SUBJECTS===================*/
    public function getSubjects($classId) {
        if (auth()->user()->role == 'teacher') {
            $user = auth()->user()->id;
            $teacher = Employee::where('emp_user_id', $user)->first();
            $teacherId = $teacher->id;

            $subjects = ClassRoutine::with(['classRoutineSubject'])
                ->where('class_id', $classId)
                ->where('teacher_id', $teacherId)
                ->whereHas('academicSession', function ($q) {
                    $q->where('status', 'active');
                })
                ->get()
                ->pluck('classRoutineSubject')
                ->whereNotNull()
                ->unique('id')
                ->values();
        } else {
            $subjects = AcademicSubject::where('class_id', $classId)->get();
        }
        return response()->json(['subjects' => $subjects]);
    }

    /*================CLASS ROUTINE===================*/

    public function AddClassRoutine()
    {
        $acSession = AcademicSession::all();
        $acSection = AcademicSection::all();
        $acClass = AcademicClass::all();
        $acSubject = AcademicSubject::all();
        $allTeacher = Employee::where('emp_status', 'active')->orderBy('emp_name', 'asc')->get();

        return view('superadmin.academic_settings.add_class_routine',compact('acSession','acSection','acClass','allTeacher','acSubject'));
    }

    public function StoreClassRoutine(Request $request){

        try {
            // Check for any overlapping schedule for the same teacher on the same day
            $overlappingSchedule = ClassRoutine::where('teacher_id', $request->teacher_id)
                ->where('class_day', $request->class_day)
                ->where('session_id', $request->session_id)
                ->where(function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('class_start_time', '<=', $request->class_start_time)
                            ->where('class_end_time', '>', $request->class_start_time);
                    })->orWhere(function ($q) use ($request) {
                        $q->where('class_start_time', '<', $request->class_end_time)
                            ->where('class_end_time', '>=', $request->class_end_time);
                    });
                })
                ->first();

            if ($overlappingSchedule) {
                $notification = array(
                    'message' => 'Schedule conflicts. Teacher has another class during this time.',
                    'alert-type' => 'error',
                );

                return redirect()->back()->with($notification);
            }

            // If no conflict, proceed to store the new schedule
            $classschedule = new ClassRoutine();
            $classschedule->id;
            $classschedule->session_id = $request->session_id;
            $classschedule->class_id = $request->class_id;
            $classschedule->section_id = $request->section_id;
            $classschedule->subject_id = $request->subject_id;
            $classschedule->teacher_id = $request->teacher_id;
            $classschedule->class_day = $request->class_day;
            $classschedule->class_start_time = $request->class_start_time;
            $classschedule->class_end_time = $request->class_end_time;
            $classschedule->period_no = $request->period_no;
            $classschedule->room_no = $request->room_no;
            $classschedule->save();

            $notification = array(
                'message' => 'A Class Routine Added Successfully',
                'alert-type' => 'success',
            );

            return redirect()->back()->with($notification);

        } catch (QueryException $exception) {
            if ($exception->getCode() === '23000') {

                $notification = array(
                    'message' => 'Routine Conflicts Class Day, Class Start Time, Class End Time must be unique',
                    'alert-type' => 'error',
                );

                return redirect()->back()->with($notification);
            }else{
                $notification = array(
                    'message' => 'Error creating Schedule',
                    'alert-type' => 'error',
                );
                return redirect()->back()->with($notification);
            }
        }  
    }
    
    public function ClassRoutine()
    {
        $classSchedule = ClassRoutine::whereHas('academicSession', function ($query) {
            $query->where('status', 'active');
        })->get()->sortBy('class_start_time');
        $acSession = AcademicSession::all();
        $acSection = AcademicSection::get();
        $acClass = AcademicClass::get();
        $allTeacher = Employee::orderBy('emp_name', 'asc')->get();
        
        // Step 5: Pass data to the view
        if(Route::currentRouteName() == 'superadmin.class.routine'){
            return view('superadmin.academic_settings.class_routine',compact('classSchedule','acSession','acSection','acClass','allTeacher'));
        }elseif(Route::currentRouteName() == 'ustaz.ustazah.class.schedule'){
            return view('ustaz_ustazah.class_schedule.class_schedule',compact('classSchedule','acSession','acSection','acClass','allTeacher'));
        }
    }

    public function StudentClassRoutine()
    {
        $user = auth()->user();
        $student = \App\Models\Student::where('user_auth_id', $user->id)->first();
        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$student || !$activeSession) {
             return redirect()->back()->with(['message' => 'No active session or student record found.', 'alert-type' => 'error']);
        }

        $promotion = \App\Models\PromotionStdRel::where('student_id', $student->id)
            ->where('academic_session_id', $activeSession->id)
            ->first();

        if (!$promotion) {
             return redirect()->back()->with(['message' => 'No active enrollment found.', 'alert-type' => 'error']);
        }

        $routines = ClassRoutine::with([
                'classRoutineClass',
                'classRoutineSection',
                'classRoutineSubject',
                'classRoutineTeacher'
            ])
            ->where('class_id', $promotion->class_id)
            ->where('section_id', $promotion->section_id)
            ->where('session_id', $activeSession->id)
            ->orderBy('class_day')
            ->orderBy('class_start_time')
            ->get();

        $dayOrder = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];
        $tables = [];

        if ($routines->isNotEmpty()) {
            $days = $routines->pluck('class_day')->unique()->values()
                ->sortBy(fn($d) => array_search($d, $dayOrder) !== false ? array_search($d, $dayOrder) : 999)
                ->values()
                ->all();

            $periods = $routines->pluck('period_no')->unique()->sort()->values()->all();

            $matrix = [];
            foreach ($routines as $it) {
                $matrix[$it->class_day][$it->period_no] = $it;
            }

            $tables[] = [
                'days'    => $days,
                'periods' => $periods,
                'matrix'  => $matrix,
            ];
        }

        return view('student.routine.my_routine', compact('tables', 'promotion'));
    }

    public function MyClassRoutine()
    {
        $user = auth()->user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first();
        $teacherId = $teacher->id;

        $routines = ClassRoutine::with([
                'classRoutineClass',
                'classRoutineSection',
                'classRoutineSubject'
            ])
            ->where('teacher_id', $teacherId)
            ->whereHas('academicSession', function ($q) {
                $q->where('status', 'active');
            })
            ->orderBy('class_day')
            ->orderBy('class_start_time')
            ->get();

        $dayOrder = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];
        $tables = [];

        if ($routines->isNotEmpty()) {
            $days = $routines->pluck('class_day')->unique()->values()
                ->sortBy(fn($d) => array_search($d, $dayOrder) !== false ? array_search($d, $dayOrder) : 999)
                ->values()
                ->all();

            $periods = $routines->pluck('period_no')->unique()->sort()->values()->all();

            $matrix = [];
            foreach ($routines as $it) {
                $matrix[$it->class_day][$it->period_no] = $it;
            }

            $tables[] = [
                'days'    => $days,
                'periods' => $periods,
                'matrix'  => $matrix,
            ];
        }

        return view('teacher.routine.my_routine', compact('tables'));
    }

    public function GetClassRoutine(Request $request)
    {
        // Dropdown data (adjust queries as needed)
        $acClass   = AcademicClass::all();
        $acSection = AcademicSection::all();
    
        $tables = [];   // prepared section-wise data for the view
        $filters = $request->only(['class_id','section_id']);
    
        // Only build tables if class is selected
        if ($request->filled('class_id')) {
            
            $query = ClassRoutine::with([
                'classRoutineClass',
                'classRoutineSection',
                'classRoutineSubject',
                'classRoutineTeacher',
                'academicSession',
            ])
            ->where('class_id', $request->class_id)
            ->whereHas('academicSession', function ($q) {
                $q->where('status', 'active');
            });
    
            // optional filters
            if ($request->filled('section_id')) {
                $query->where('section_id', $request->section_id);
            }
    
            // Sort by day, then by start time
            $routines = $query
                ->orderBy('class_day')
                ->orderBy('class_start_time')
                ->get();
    
            // Group by section (null means “No Section”)
            $bySection = $routines->groupBy('section_id');
    
            // Desired day order (adjust to your week)
            $dayOrder = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];
    
            foreach ($bySection as $sectionId => $items) {
                // Unique sorted days (by $dayOrder)
                $days = $items->pluck('class_day')->unique()->values()
                    ->sortBy(fn($d) => array_search($d, $dayOrder) !== false ? array_search($d, $dayOrder) : 999)
                    ->values()
                    ->all();
    
                // Unique sorted periods (numeric)
                $periods = $items->pluck('period_no')->unique()->sort()->values()->all();
    
                // Build a matrix [day][period] = routine
                $matrix = [];
                foreach ($items as $it) {
                    $matrix[$it->class_day][$it->period_no] = $it;
                }
    
                // Section title
                $first = $items->first();
                $sectionName = $first?->classRoutineSection?->section_name ?? 'No Section';
    
                $tables[] = [
                    'section_id'   => $sectionId,
                    'section_name' => $sectionName,
                    'days'         => $days,
                    'periods'      => $periods,
                    'matrix'       => $matrix,
                ];
            }
        }
    
        return view('superadmin.academic_settings.class_routine', [
            'acClass'  => $acClass,
            'acSection'=> $acSection,
            'tables'   => $tables,   // section-wise prepared data
            'filters'  => $filters,  // to keep selected values in the form
        ]);
    }
    


    public function EditClassRoutine($id)
    {
        $routineEdit = ClassRoutine::findOrFail($id);
        $acSession = AcademicSession::all();
        $acSection = AcademicSection::where('class_id', $routineEdit->class_id)->get();
        $acClass = AcademicClass::all();
        $acSubject = AcademicSubject::where('class_id', $routineEdit->class_id)->get();
        $allTeacher = Employee::where('emp_status', 'active')->orderBy('emp_name', 'asc')->get();

        return view('superadmin.academic_settings.edit_class_routine', compact('routineEdit', 'acSession', 'acSection', 'acClass', 'allTeacher', 'acSubject'));
    }

    public function UpdateClassRoutine(Request $request, $id)
    {
        try {
            $classschedule = ClassRoutine::findOrFail($id);

            // Check for any overlapping schedule for the same teacher on the same day
            $overlappingSchedule = ClassRoutine::where('teacher_id', $request->teacher_id)
                ->where('class_day', $request->class_day)
                ->where('session_id', $request->session_id)
                ->where('id', '!=', $id)
                ->where(function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('class_start_time', '<=', $request->class_start_time)
                            ->where('class_end_time', '>', $request->class_start_time);
                    })->orWhere(function ($q) use ($request) {
                        $q->where('class_start_time', '<', $request->class_end_time)
                            ->where('class_end_time', '>=', $request->class_end_time);
                    });
                })
                ->first();

            if ($overlappingSchedule) {
                $notification = array(
                    'message' => 'Schedule conflicts. Teacher has another class during this time.',
                    'alert-type' => 'error',
                );
                return redirect()->back()->with($notification);
            }

            $classschedule->session_id = $request->session_id;
            $classschedule->class_id = $request->class_id;
            $classschedule->section_id = $request->section_id;
            $classschedule->subject_id = $request->subject_id;
            $classschedule->teacher_id = $request->teacher_id;
            $classschedule->class_day = $request->class_day;
            $classschedule->class_start_time = $request->class_start_time;
            $classschedule->class_end_time = $request->class_end_time;
            $classschedule->period_no = $request->period_no;
            $classschedule->room_no = $request->room_no;
            $classschedule->save();

            $notification = array(
                'message' => 'Class Routine Updated Successfully',
                'alert-type' => 'success',
            );

            return redirect()->route('superadmin.get.class.routine', ['class_id' => $request->class_id])->with($notification);

        } catch (\Illuminate\Database\QueryException $exception) {
            $notification = array(
                'message' => 'Error updating Schedule. Routine overlaps.',
                'alert-type' => 'error',
            );
            return redirect()->back()->with($notification);
        }  
    }

    public function DeleteClassRoutine($id)
    {
        $routine = ClassRoutine::findOrFail($id);
        $routine->delete();

        $notification = array(
            'message' => 'Class Routine Deleted Successfully',
            'alert-type' => 'success',
        );

        return redirect()->back()->with($notification);
    }
}
