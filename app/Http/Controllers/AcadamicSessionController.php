<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicSession;

class AcadamicSessionController extends Controller
{
    public function AcademicSession()
    {
        $academic_sessions = AcademicSession::all();
        return view('superadmin.academic_sessions.academic_sessions', compact('academic_sessions'));
    }

    public function AcademicSessionStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'session_name' => 'required|string|max:255',
            'session_start_date' => 'required|date',
            'session_end_date' => 'required|date',
            'status' => 'required|in:Active,Inactive',
        ]);

        // Store the academic session (this is just a placeholder, implement your own logic)
        AcademicSession::create([
            'session_name' => $request->session_name,
            'session_start_date' => $request->session_start_date,
            'session_end_date' => $request->session_end_date,
            'status' => $request->status,
        ]);

        return redirect()->route('superadmin.academic.sessions')->with('success', 'Academic session added successfully.');
    }

    public function AcademicSessionEdit($id)
    {
        $asessionEdit = AcademicSession::findOrFail($id);
        $academic_sessions = AcademicSession::all();
        return view('superadmin.academic_sessions.academic_sessions', compact('asessionEdit', 'academic_sessions'));
    }

    public function AcademicSessionUpdate(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'session_name' => 'required|string|max:255',
            'session_start_date' => 'required|date',
            'session_end_date' => 'required|date',
            'status' => 'required|in:Active,Inactive',
        ]);

        // Update the academic session
        $academic_session = AcademicSession::findOrFail($id);
        $academic_session->update([
            'session_name' => $request->session_name,
            'session_start_date' => $request->session_start_date,
            'session_end_date' => $request->session_end_date,
            'status' => $request->status,
        ]);

        return redirect()->route('superadmin.academic.sessions')->with('success', 'Academic session updated successfully.');
    }

    public function AcademicSessionDestroy($id)
    {
        $academic_session = AcademicSession::findOrFail($id);
        $academic_session->delete();

        return redirect()->route('superadmin.academic.sessions')->with('success', 'Academic session deleted successfully.');
    }
}
