<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamGrading;
use App\Models\ExamMarks;
use App\Models\ExamMarksDistribution;
use Illuminate\Support\Facades\Validator;
use DB;
use Auth;
use Route;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    //Exam settings By Super Admin
    public function ExamView()
    {
        $allExam = Exam::all();
        return view('superadmin.exam_settings.exam_settings', compact('allExam'));
    }

    public function ExamStore(Request $request){

        $examstore = new Exam();
        $examstore->id;
        $examstore->exam_name = $request->exam_name;
        $examstore->exam_notes = $request->exam_notes;
        $examstore->save();

		$notification = array(
    		'message' => 'Exam Created Successfully',
    		'alert-type' => 'success',
    	);

    	return redirect()->back()->with($notification);

    }

    public function ExamEdit($id)
    {
        $examedit = Exam::where('id', $id)->first();
        $allExam = Exam::all();
        return view('superadmin.exam_settings.exam_settings', compact('examedit','allExam'));
    }

    public function UpdateExam(Request $request, $id)
    {
        $examupdate = Exam::findOrFail($id);
        $examupdate->exam_name = $request->input('exam_name');
        $examupdate->exam_notes = $request->input('exam_notes');

        $examupdate->save();
        
        $notification = array(
    		'message' => 'Exam Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.exam.settings')->with($notification);
    }
    
    public function DeleteExam($id)
    {
        // Check if any Marks are Related to this Exam
        $relatedMarks = ExamMarks::where('exam_id', $id)->exists();
    
        if ($relatedMarks) {
            $notification = [
                'message' => 'This exam has marks for students, Cannot delete this Exam.',
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($notification);
        }
    
        // Proceed to delete the class
        $exam = Exam::findOrFail($id);
        $exam->delete();
    
        $notification = [
            'message' => 'Exam Deleted Successfully',
            'alert-type' => 'success',
        ];
    
        return redirect()->back()->with($notification);
    }


    //Exam Marks Distribution settings By Super Admin
    public function ExamMarksDistributionView()
    {
        $allExamMD = ExamMarksDistribution::all();
        return view('superadmin.exam_settings.exam_marks_distribution_settings', compact('allExamMD'));
    }

    public function ExamMarksDistributionStore(Request $request){

        $examstore = new ExamMarksDistribution();
        $examstore->id;
        $examstore->marks_distributions_name = $request->marks_distributions_name;
        $examstore->marks_alloted = $request->marks_alloted;
        $examstore->save();

		$notification = array(
    		'message' => 'Exam Marks Distribution Created Successfully',
    		'alert-type' => 'success',
    	);

    	return redirect()->back()->with($notification);

    }

    public function ExamMarksDistributionEdit($id)
    {
        $examMDedit = ExamMarksDistribution::where('id', $id)->first();
        $allExamMD = ExamMarksDistribution::all();
        return view('superadmin.exam_settings.exam_marks_distribution_settings', compact('examMDedit','allExamMD'));
    }

    public function UpdateExamMarksDistribution(Request $request, $id)
    {
        $examupdate = ExamMarksDistribution::findOrFail($id);
        $examupdate->marks_distributions_name = $request->input('marks_distributions_name');
        $examupdate->marks_alloted = $request->input('marks_alloted');

        $examupdate->save();
        
        $notification = array(
    		'message' => 'Exam Marks Distribution Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.exam.marks.distribution.settings')->with($notification);
    }
    
    public function DeleteExamMarksDistribution($id)
    {
        // Check if any Marks are Related to this Exam
        $relatedMarks = ExamMarks::where('marks_distribution_id', $id)->exists();
    
        if ($relatedMarks) {
            $notification = [
                'message' => 'This Exam Marks Distribution has marks for students, Cannot delete this.',
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($notification);
        }
    
        // Proceed to delete the class
        $exam = ExamMarksDistribution::findOrFail($id);
        $exam->delete();
    
        $notification = [
            'message' => 'Exam Marks Distribution Deleted Successfully',
            'alert-type' => 'success',
        ];
    
        return redirect()->back()->with($notification);
    }

    //Exam Grading settings By Super Admin

    public function ExamGradingView()
    {
        $exGrading = ExamGrading::all();
        return view('superadmin.exam_settings.exam_grading', compact('exGrading'));
    }

    public function ExamGradingStore(Request $request){

        $egstore = new ExamGrading();
        $egstore->id;
        $egstore->grade_name = $request->grade_name;
        $egstore->grade_point = $request->grade_point;
        $egstore->mark_form = $request->mark_form;
        $egstore->mark_upto = $request->mark_upto;
        $egstore->result_note = $request->result_note;
        $egstore->save();

		$notification = array(
    		'message' => 'Exam Grading Created Successfully',
    		'alert-type' => 'success',
    	);

    	return redirect()->back()->with($notification);

    }

    public function ExamGradingEdit($id)
    {
        $exGradingEdit = ExamGrading::where('id', $id)->first();
        $exGrading = ExamGrading::all();
        return view('superadmin.exam_settings.exam_grading', compact('exGradingEdit','exGrading'));
    }

    public function UpdateExamGrading(Request $request, $id)
    {
        $egupdate = ExamGrading::findOrFail($id);
        $egupdate->grade_name = $request->input('grade_name');
        $egupdate->grade_point = $request->input('grade_point');
        $egupdate->mark_form = $request->input('mark_form');
        $egupdate->mark_upto = $request->input('mark_upto');
        $egupdate->result_note = $request->input('result_note');

        $egupdate->save();
        
        $notification = array(
    		'message' => 'Exam Grading Updated Successfully',
    		'alert-type' => 'success',
    	);

        return redirect()->route('superadmin.exam.grading')->with($notification);
    }
    
    public function DeleteExamGrading($id)
    {
        // Proceed to delete the class
        $class = ExamGrading::findOrFail($id);
        $class->delete();
    
        $notification = [
            'message' => 'Exam Grading Deleted Successfully',
            'alert-type' => 'success',
        ];
    
        return redirect()->back()->with($notification);
    }
}
