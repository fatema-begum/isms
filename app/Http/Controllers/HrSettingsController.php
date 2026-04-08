<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Designation;

class HrSettingsController extends Controller
{
    // Department Methods
    public function Departments()
    {
        $departments = Department::all();
        return view('superadmin.hr_settings.departments', compact('departments'));
    }

    public function DepartmentsStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        // Store the academic class (this is just a placeholder, implement your own logic)
        Department::create([
            'department_name' => $request->department_name,
        ]);

        $notification = array(
    		'message' => 'Department Created Successfully',
    		'alert-type' => 'success',
    	);

    	return redirect()->route('superadmin.hr.departments')->with($notification);
    }

    public function DepartmentsEdit($id)
    {
        $departmentEdit = Department::findOrFail($id);
        $departments = Department::all();
        return view('superadmin.hr_settings.departments', compact('departmentEdit', 'departments'));
    }

    public function DepartmentsUpdate(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        // Update the academic class
        $department = Department::findOrFail($id);
        $department->update([
            'department_name' => $request->department_name,
        ]);

        $notification = array(
    		'message' => 'Department Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.hr.departments')->with($notification);
    }

    public function DepartmentsDestroy($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        $notification = array(
    		'message' => 'Department Deleted Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.hr.departments')->with($notification);
    }


    // Designation Methods
    public function Designations()
    {
        $designations = Designation::all();
        return view('superadmin.hr_settings.designations', compact('designations'));
    }

    public function DesignationsStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'designation_name' => 'required|string|max:255',
        ]);

        // Store the academic class (this is just a placeholder, implement your own logic)
        Designation::create([
            'designation_name' => $request->designation_name,
        ]);

        $notification = array(
    		'message' => 'Designation Created Successfully',
    		'alert-type' => 'success',
    	);

    	return redirect()->route('superadmin.hr.designations')->with($notification);
    }

    public function DesignationsEdit($id)
    {
        $designationEdit = Designation::findOrFail($id);
        $designations = Designation::all();
        return view('superadmin.hr_settings.designations', compact('designationEdit', 'designations'));
    }

    public function DesignationsUpdate(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'designation_name' => 'required|string|max:255',
        ]);

        // Update the academic class
        $designation = Designation::findOrFail($id);
        $designation->update([
            'designation_name' => $request->designation_name,
        ]);

        $notification = array(
    		'message' => 'Designation Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.hr.designations')->with($notification);
    }

    public function DesignationsDestroy($id)
    {
        $designation = Designation::findOrFail($id);
        $designation->delete();

        $notification = array(
    		'message' => 'Designation Deleted Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.hr.designations')->with($notification);
    }
}
