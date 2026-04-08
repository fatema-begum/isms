<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use App\Models\PromotionStdRel;
use App\Models\AcademicClass;
use App\Models\AcademicSection;
use App\Models\AcademicSession;
use App\Models\ClassRoutine;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Show student admission form
     */
    public function StudentAdmission()
    {
        $classes = AcademicClass::all();
        $sections = AcademicSection::all();

        return view('superadmin.student.admission', compact('classes', 'sections'));
    }

    /**
     * Show all students
     */
    /*
    public function AllStudent()
    {
        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$activeSession) {
            $notification = array(
                'message' => 'No active academic session found. Please create one.',
                'alert-type' => 'error',
            );
            return redirect()->back()->with($notification);
        }

        $acclasses = AcademicClass::all();

        $students = PromotionStdRel::where('academic_session_id', $activeSession->id)->with(['promotionToStudent', 'promotionToSession', 'promotionToClass', 'promotionToSection'])->latest()->get();
        
        return view('superadmin.student.all_student', compact('students', 'acclasses'));
    }
    */

    public function AllStudent(Request $request)
    {
        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$activeSession) {
            return redirect()->back()->with([
                'message' => 'No active academic session found. Please create one.',
                'alert-type' => 'error'
            ]);
        }

        $acclasses = AcademicClass::all();

        // Base Query
        $query = PromotionStdRel::where('academic_session_id', $activeSession->id)
            ->with(['promotionToStudent', 'promotionToSession', 'promotionToClass', 'promotionToSection']);

        // Filters
        if ($request->class_id) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->section_id) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->filled('query')) {
            $search = $request->input('query');

            $query->whereHas('promotionToStudent', function ($q) use ($search) {
                $q->where('student_name', 'like', '%' . $search . '%')
                ->orWhere('student_id', 'like', '%' . $search . '%');
            });
        }

        // Paginate results (10 per page)
        $students = $query->latest()->paginate(10);

        // Keep search values on pagination
        $students->appends($request->all());

        return view('superadmin.student.all_student', compact('students', 'acclasses'));
    }


    /**
     * Store a new student
     */
    public function StudentStore(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_id' => 'required|unique:students,student_id',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'present_address' => 'required|string',
            'father_phone_number' => 'required|string',
            'student_image' => 'nullable|image|mimes:jpg,jpeg,png|max:8093',
            'admission_date' => 'required|date',
            'class_id' => 'required|exists:academic_classes,id',
            'section_id' => 'required|exists:academic_sections,id',
        ]);

        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$activeSession) {
            $notification = array(
                'message' => 'No active academic session found. Please create one.',
                'alert-type' => 'error',
            );
            return redirect()->back()->with($notification);
        }

        // Create user for student login
        $user = User::create([
            'name' => $request->student_name,
            'email' => $request->email ?? strtolower($request->username) . '@school.com',
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'student',
            'status' => 'active',
        ]);

        // Prepare student data first
        $student = new Student();
        $student->student_name = $request->student_name;
        $student->student_id = $request->student_id;
        $student->father_name = $request->father_name;
        $student->mother_name = $request->mother_name;
        $student->date_of_birth = $request->date_of_birth;
        $student->gender = $request->gender;
        $student->present_address = $request->present_address;
        $student->permanent_address = $request->permanent_address;
        $student->father_phone_number = $request->father_phone_number;
        $student->mother_phone_number = $request->mother_phone_number;
        $student->blood_group = $request->blood_group;
        $student->emergency_contact_name = $request->emergency_contact_name;
        $student->admission_date = $request->admission_date;
        $student->sibling_information = $request->sibling_information;
        $student->user_auth_id = $user->id;

        if ($request->file('student_image')) {

            // Make directory if not exists
            $destination = public_path('upload/student_image');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // DELETE old image IF ANY (not needed for create, but kept for future use)
            if ($student->student_image) {
                @unlink(public_path('upload/student_image/' . $student->student_image));
            }

            // Upload New Image
            $file = $request->file('student_image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/student_image'), $filename);

            // Save filename to DB
            $student->student_image = $filename;
        }

        // SAVE STUDENT
        $student->save();

        // Save promotion info
        PromotionStdRel::create([
            'student_id' => $student->id,
            'academic_session_id' => $activeSession->id,
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'status' => 'active',
        ]);

        $notification = array(
            'message' => 'Student Admitted Successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('superadmin.all.student')->with($notification);
    }


    /**
     * View student profile
     */
    public function StudentView($id)
    {
        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$activeSession) {
            $notification = array(
                'message' => 'No active academic session found. Please create one.',
                'alert-type' => 'error',
            );
            return redirect()->back()->with($notification);
        }
        
        $student = Student::findOrFail($id);
        $promotion = PromotionStdRel::where('student_id', $id)
            ->where('academic_session_id', $activeSession->id)
            ->with(['promotionToClass', 'promotionToSection'])
            ->first();
        $user = User::find($student->user_auth_id);

        return view('superadmin.student.view_student', compact('student', 'promotion', 'user'));
    }

    /**
     * Edit student info
     */
    public function StudentEdit($id)
    {
        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$activeSession) {
            $notification = array(
                'message' => 'No active academic session found. Please create one.',
                'alert-type' => 'error',
            );
            return redirect()->back()->with($notification);
        }
        
        $student = Student::findOrFail($id);
        $promotion = PromotionStdRel::where('student_id', $id)->where('academic_session_id',$activeSession->id)->first();
        $user = User::find($student->user_auth_id);
        $classes = AcademicClass::all();
        $sections = AcademicSection::all();
        $sessions = AcademicSession::all();

        return view('superadmin.student.edit_student', compact('student', 'promotion', 'classes', 'sections', 'sessions', 'user'));
    }

    /**
     * Update student info
     */
    public function StudentUpdate(Request $request, $id)
    {
        $activeSession = AcademicSession::where('status', 'Active')->first();

        if (!$activeSession) {
            $notification = array(
                'message' => 'No active academic session found. Please create one.',
                'alert-type' => 'error',
            );
            return redirect()->back()->with($notification);
        }
        
        $student = Student::findOrFail($id);

        $request->validate([
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'present_address' => 'required|string',
            'father_phone_number' => 'required|string',
            'student_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $student->student_image;
        if ($request->hasFile('student_image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('student_image')->store('students', 'public');
        }

        $student->update([
            'student_name' => $request->student_name,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'present_address' => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'father_phone_number' => $request->father_phone_number,
            'mother_phone_number' => $request->mother_phone_number,
            'blood_group' => $request->blood_group,
            'emergency_contact_name' => $request->emergency_contact_name,
            'sibling_information' => $request->sibling_information,
            'student_image' => $imagePath,
        ]);

        $promotion = PromotionStdRel::where('student_id', $id)->where('academic_session_id',$activeSession->id)->first();
        if ($promotion) {
            $promotion->update([
                'academic_session_id' => $request->academic_session_id,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'status' => $request->status,
            ]);
        }

        $user = User::find($student->user_auth_id);
        if ($user) {
            $user->update([
                'name' => $request->student_name,
                'status' => $request->status,
                'username' => $request->username,
                'email' => $request->email,
                'password' => $request->password ? Hash::make($request->password) : $user->password,
            ]);
        }

         $notification = array(
            'message' => 'Student Updated Successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('superadmin.all.student')->with($notification);
    }

    /**
     * Delete student
     */
    public function StudentDestroy($id)
    {
        $student = Student::findOrFail($id);
        if ($student->student_image && Storage::disk('public')->exists($student->student_image)) {
            Storage::disk('public')->delete($student->student_image);
        }

        $student->delete();
        PromotionStdRel::where('student_id', $id)->delete();
        $user = User::find($student->user_auth_id);
        if ($user) {
            $user->delete();
        }
        return redirect()->route('superadmin.all.student')->with('success', 'Student deleted successfully!');
    }

    public function MyTeacherStudents(Request $request)
    {
        $activeSession = AcademicSession::where('status', 'Active')->first();
        if (!$activeSession) {
            return back()->with(['message' => 'No active academic session found.', 'alert-type' => 'error']);
        }

        $user = Auth::user()->id;
        $teacher = Employee::where('emp_user_id', $user)->first();
        $teacherId = $teacher->id;

        // Get classes and sections assigned to this teacher in current session routine
        $assignedRoutine = ClassRoutine::where('teacher_id', $teacherId)
            ->whereHas('academicSession', function ($q) { $q->where('status', 'active'); })
            ->get();

        $assignedClassIds = $assignedRoutine->pluck('class_id')->unique();
        $assignedSectionIds = $assignedRoutine->pluck('section_id')->unique();

        $acclasses = AcademicClass::whereIn('id', $assignedClassIds)->get();

        // Base Query - only students in class/sections assigned to teacher
        $query = PromotionStdRel::where('academic_session_id', $activeSession->id)
            ->whereIn('class_id', $assignedClassIds)
            ->whereIn('section_id', $assignedSectionIds)
            ->with(['promotionToStudent', 'promotionToClass', 'promotionToSection']);

        // Additional Filters (within teacher's reach)
        if ($request->class_id) { $query->where('class_id', $request->class_id); }
        if ($request->section_id) { $query->where('section_id', $request->section_id); }
        if ($request->filled('query')) {
            $search = $request->input('query');
            $query->whereHas('promotionToStudent', function ($q) use ($search) {
                $q->where('student_name', 'like', '%' . $search . '%')
                  ->orWhere('student_id', 'like', '%' . $search . '%');
            });
        }

        $students = $query->latest()->paginate(12);
        $students->appends($request->all());

        return view('teacher.student.my_students', compact('students', 'acclasses'));
    }

    public function TeacherStudentProfile($id)
    {
        $student = Student::findOrFail($id);
        
        $activeSession = AcademicSession::where('status', 'Active')->first();
        $promotion = PromotionStdRel::where('student_id', $student->id)
            ->where('academic_session_id', $activeSession->id)
            ->with(['promotionToClass', 'promotionToSection'])
            ->first();
        $user = User::find($student->user_auth_id);

        return view('teacher.student.view_student', compact('student', 'promotion', 'user'));
    }

    public function StudentProfile()
    {
        $id = Auth::user()->id;
        $student = Student::where('user_auth_id', $id)->first();
        $activeSession = AcademicSession::where('status', 'Active')->first();
        $promotion = PromotionStdRel::where('student_id', $student->id)
            ->where('academic_session_id', $activeSession->id)
            ->with(['promotionToClass', 'promotionToSection'])
            ->first();
        
        return view('student.profile.view_profile', compact('student', 'promotion'));
    }

    public function StudentProfileEdit()
    {
        $id = Auth::user()->id;
        $student = Student::where('user_auth_id', $id)->first();
        
        return view('student.profile.edit_profile', compact('student'));
    }

    public function StudentProfileUpdate(Request $request)
    {
        $id = Auth::user()->id;
        $student = Student::where('user_auth_id', $id)->first();
        
        $request->validate([
            'student_name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'student_phone' => 'required',
            'student_image' => 'mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Update Student Table
        $data = Student::find($student->id);
        $data->student_name = $request->student_name;
        $data->father_phone_number = $request->student_phone; // Map to father_phone_number if that's the primary contact
        $data->gender = $request->gender;
        $data->blood_group = $request->blood_group;
        $data->date_of_birth = $request->dob;
        $data->present_address = $request->address;

        if ($request->file('student_image')) {
            $file = $request->file('student_image');
            if($data->student_image) {
                @unlink(public_path('upload/student_image/'.$data->student_image));
            }
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/student_image'), $filename);
            $data['student_image'] = $filename;
        }
        $data->save();

        // Update User Table
        $user = User::find($id);
        $user->name = $request->student_name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('student.profile.view')->with(['message' => 'Profile Updated Successfully', 'alert-type' => 'success']);
    }

    public function StudentPasswordUpdate(Request $request)
    {
        $request->validate([
            'oldpassword' => 'required',
            'password' => 'required|confirmed',
        ]);

        $hashedPassword = Auth::user()->password;
        if (Hash::check($request->oldpassword, $hashedPassword)) {
            $user = User::find(Auth::id());
            $user->password = Hash::make($request->password);
            $user->save();
            Auth::logout();
            return redirect()->route('login')->with(['message' => 'Password Changed Successfully. Please login with new password.', 'alert-type' => 'success']);
        } else {
            return redirect()->back()->with(['message' => 'Old Password does not match!', 'alert-type' => 'error']);
        }
    }
}
