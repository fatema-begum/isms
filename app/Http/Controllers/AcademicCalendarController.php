<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\AcademicCalendar;

class AcademicCalendarController extends Controller
{
    public function AllHoliday()
    {
        $holidays = AcademicCalendar::where('type', 'holiday')->latest()->get();
        return view('superadmin.academic_calendar.all_holiday', compact('holidays'));
    }

    public function StudentCalendar()
    {
        $holidays = AcademicCalendar::where('status', 'active')->orderBy('start_date', 'asc')->get();
        return view('student.academic_calendar.calendar', compact('holidays'));
    }

    public function TeacherCalendar()
    {
        $holidays = AcademicCalendar::where('type', 'holiday')->where('status', 'active')->orderBy('start_date', 'asc')->get();
        return view('teacher.academic_calendar.calendar', compact('holidays'));
    }

    public function AddHoliday()
    {
        return view('superadmin.academic_calendar.add_holiday');
    }

    public function StoreHoliday(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
        ]);

        AcademicCalendar::create([
            'title' => $request->title,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'type' => 'holiday',
            'description' => $request->description,
            'status' => $request->status ?? 'active',
        ]);

        $notification = [
            'message' => 'Holiday Added Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('superadmin.all.holiday')->with($notification);
    }

    public function EditHoliday($id)
    {
        $holiday = AcademicCalendar::findOrFail($id);
        return view('superadmin.academic_calendar.edit_holiday', compact('holiday'));
    }

    public function UpdateHoliday(Request $request, $id)
    {
        $holiday = AcademicCalendar::findOrFail($id);
        
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
        ]);

        $holiday->update([
            'title' => $request->title,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
            'status' => $request->status ?? 'active',
        ]);

        $notification = [
            'message' => 'Holiday Updated Successfully',
            'alert-type' => 'info'
        ];

        return redirect()->route('superadmin.all.holiday')->with($notification);
    }

    public function DestroyHoliday($id)
    {
        AcademicCalendar::findOrFail($id)->delete();

        $notification = [
            'message' => 'Holiday Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }
}
