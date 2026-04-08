<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HumanResourceController extends Controller
{
    /**
     * Show student admission form
     */
    public function EmployeeAdd()
    {
        $departments = Department::all();
        $designations = Designation::all();

        return view('superadmin.human_resource.add_employee', compact('departments', 'designations'));
    }

    /*
     * Show all Employees
     */

    public function AllEmployee(Request $request)
    {
        $departments = Department::all();
        $designations = Designation::all();

        // Base Query
        $query = Employee::with(['empToDesignation', 'empToDepartment']);

        // Filters
        if ($request->department_id) {
            $query->where('emp_department_id', $request->department_id);
        }

        if ($request->designation_id) {
            $query->where('emp_designation_id', $request->designation_id);
        }

        if ($request->emp_status) {
            $query->where('emp_status', $request->emp_status);
        }

        // Search by name OR ID
        if ($request->filled('query')) {
            $search = $request->input('query');

            $query->where(function ($q) use ($search) {
                $q->where('emp_name', 'like', '%' . $search . '%')
                    ->orWhere('emp_id', 'like', '%' . $search . '%');
            });
        }

        // Paginate results (10 per page)
        $employees = $query->latest()->paginate(10);

        // Keep search values in pagination links
        $employees->appends($request->all());

        return view('superadmin.human_resource.all_employee', compact('employees', 'departments', 'designations'));
    }



    /**
     * Store a new student
     */
    public function EmployeeStore(Request $request)
    {
        $request->validate([
            'emp_name' => 'required|string|max:255',
            'emp_id' => 'required|unique:employees,emp_id',
            'emp_designation_id' => 'required|exists:designations,id',
            'emp_department_id' => 'required|exists:departments,id',
            'emp_phone' => 'nullable|string|max:20',
            'emp_email' => 'nullable|email|max:255',
            'emp_joining_date' => 'nullable|date',

        ]);


        // Create user for employee login
        $user = User::create([
            'name' => $request->emp_name,
            'email' => $request->emp_email,
            'username' => $request->username,
            'password' => $request->password ? Hash::make($request->password) : Hash::make('123456'),
            'role' => 'teacher',
            'status' => 'active',
        ]);

        // Prepare employee data first
        $employee = new Employee();
        $employee->emp_id = $request->emp_id;
        $employee->emp_name = $request->emp_name;
        $employee->emp_gender = $request->emp_gender;
        $employee->emp_date_of_birth = $request->emp_date_of_birth;
        $employee->emp_religion = $request->emp_religion;
        $employee->emp_present_address = $request->emp_present_address;
        $employee->emp_permanent_address = $request->emp_permanent_address;
        $employee->emp_qualification = $request->emp_qualification;
        $employee->emp_joining_date = $request->emp_joining_date;
        $employee->emp_starting_salary = $request->emp_starting_salary;
        $employee->emp_phone = $request->emp_phone;
        $employee->emp_address = $request->emp_address;
        $employee->emp_short_bio = $request->emp_short_bio;
        $employee->emp_designation_id = $request->emp_designation_id;
        $employee->emp_department_id = $request->emp_department_id;
        $employee->emp_type = $request->emp_type;
        $employee->emp_job_type = $request->emp_job_type;
        $employee->emp_user_id = $user->id;
        $employee->emp_status = 'active';

        if ($request->file('emp_image')) {

            // Make directory if not exists
            $destination = public_path('upload/emp_image');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // DELETE old image IF ANY (not needed for create, but kept for future use)
            if ($employee->emp_image) {
                @unlink(public_path('upload/emp_image/' . $employee->emp_image));
            }

            // Upload New Image
            $file = $request->file('emp_image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/emp_image'), $filename);

            // Save filename to DB
            $employee->emp_image = $filename;
        }

        if ($request->file('emp_document')) {

            // Make directory if not exists
            $destination = public_path('upload/emp_document');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // DELETE old image IF ANY (not needed for create, but kept for future use)
            if ($employee->emp_document) {
                @unlink(public_path('upload/emp_document/' . $employee->emp_document));
            }

            // Upload New Image
            $file = $request->file('emp_document');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/emp_document'), $filename);

            // Save filename to DB
            $employee->emp_document = $filename;
        }

        // SAVE STUDENT
        $employee->save();

        $notification = array(
            'message' => 'Employee Added Successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('superadmin.all.employee')->with($notification);
    }


    /**
     * View employee info
     */
    public function EmployeeView($id)
    {
        $employee = Employee::with(['empToDesignation', 'empToDepartment'])->findOrFail($id);
        $user = User::find($employee->emp_user_id);

        return view('superadmin.human_resource.view_employee', compact('employee', 'user'));
    }

    /**
     * Edit student info
     */
    public function EmployeeEdit($id)
    {

        $employee = Employee::findOrFail($id);
        $user = User::find($employee->emp_user_id);
        $departments = Department::all();
        $designations = Designation::all();

        return view('superadmin.human_resource.edit_employee', compact('employee', 'departments', 'designations', 'user'));
    }

    /**
     * Update student info
     */
    public function EmployeeUpdate(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'emp_name' => 'required|string|max:255',
            'emp_id' => 'required|unique:employees,emp_id,' . $employee->id,
            'emp_designation_id' => 'required|exists:designations,id',
            'emp_department_id' => 'required|exists:departments,id',
            'emp_phone' => 'nullable|string|max:20',
            'emp_email' => 'nullable|email|max:255',
            'emp_joining_date' => 'nullable|date',
        ]);

        $filenameImage = $employee->emp_image;
        if ($request->file('emp_image')) {
            $destination = public_path('upload/emp_image');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            if ($employee->emp_image && file_exists(public_path('upload/emp_image/' . $employee->emp_image))) {
                @unlink(public_path('upload/emp_image/' . $employee->emp_image));
            }
            $file = $request->file('emp_image');
            $filenameImage = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/emp_image'), $filenameImage);
        }

        $filenameDoc = $employee->emp_document;
        if ($request->file('emp_document')) {
            $destination = public_path('upload/emp_document');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            if ($employee->emp_document && file_exists(public_path('upload/emp_document/' . $employee->emp_document))) {
                @unlink(public_path('upload/emp_document/' . $employee->emp_document));
            }
            $file = $request->file('emp_document');
            $filenameDoc = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/emp_document'), $filenameDoc);
        }

        $employee->update([
            'emp_id' => $request->emp_id,
            'emp_name' => $request->emp_name,
            'emp_gender' => $request->emp_gender,
            'emp_date_of_birth' => $request->emp_date_of_birth,
            'emp_religion' => $request->emp_religion,
            'emp_present_address' => $request->emp_present_address,
            'emp_permanent_address' => $request->emp_permanent_address,
            'emp_qualification' => $request->emp_qualification,
            'emp_joining_date' => $request->emp_joining_date,
            'emp_starting_salary' => $request->emp_starting_salary,
            'emp_phone' => $request->emp_phone,
            'emp_address' => $request->emp_address,
            'emp_short_bio' => $request->emp_short_bio,
            'emp_designation_id' => $request->emp_designation_id,
            'emp_department_id' => $request->emp_department_id,
            'emp_type' => $request->emp_type,
            'emp_job_type' => $request->emp_job_type,
            'emp_image' => $filenameImage,
            'emp_document' => $filenameDoc,
            'emp_status' => $request->emp_status,
        ]);


        $user = User::find($employee->emp_user_id);
        if ($user) {
            $user->update([
                'name' => $request->emp_name,
                'email' => $request->emp_email,
                'username' => $request->username,
                'password' => $request->password ? Hash::make($request->password) : $user->password,
                'role' => 'teacher',
                'status' => $request->emp_status,
            ]);
        }


        $notification = array(
            'message' => 'Employee Updated Successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('superadmin.all.employee')->with($notification);
    }

    /**
     * Delete student
     */
    public function EmployeeDestroy($id)
    {
        $employee = Employee::findOrFail($id);
        if ($employee->emp_image && file_exists(public_path('upload/emp_image/' . $employee->emp_image))) {
            @unlink(public_path('upload/emp_image/' . $employee->emp_image));
        }
        if ($employee->emp_document && file_exists(public_path('upload/emp_document/' . $employee->emp_document))) {
            @unlink(public_path('upload/emp_document/' . $employee->emp_document));
        }

        $employee->delete();
        User::where('id', $employee->emp_user_id)->delete();

        return redirect()->route('superadmin.all.employee')->with('success', 'Employee deleted successfully!');
    }
}
