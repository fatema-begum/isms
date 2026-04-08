<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeCategory;
use App\Models\FeeAmount;
use App\Models\StudentFee;
use App\Models\AcademicSession;
use App\Models\AcademicClass;
use App\Models\Student;
use App\Models\PromotionStdRel;
use Illuminate\Support\Facades\DB;

class StudentFeeController extends Controller
{
    // Fee Category
    public function ViewFeeCategory()
    {
        $allData = FeeCategory::all();
        return view('superadmin.fees.view_fee_category', compact('allData'));
    }

    public function AddFeeCategory()
    {
        return view('superadmin.fees.add_fee_category');
    }

    public function StoreFeeCategory(Request $request)
    {
        $request->validate(['name' => 'required|unique:fee_categories,name']);
        FeeCategory::create(['name' => $request->name]);
        return redirect()->route('superadmin.view.fee.category')->with(['message' => 'Fee Category Created', 'alert-type' => 'success']);
    }

    // Fee Amount
    public function ViewFeeAmount()
    {
        $allData = FeeAmount::select('fee_category_id')->groupBy('fee_category_id')->get();
        return view('superadmin.fees.view_fee_amount', compact('allData'));
    }

    public function AddFeeAmount()
    {
        $fee_categories = FeeCategory::all();
        $classes = AcademicClass::all();
        return view('superadmin.fees.add_fee_amount', compact('fee_categories', 'classes'));
    }

    public function StoreFeeAmount(Request $request)
    {
        $countClass = count($request->class_id);
        if ($countClass != NULL) {
            for ($i = 0; $i < $countClass; $i++) {
                FeeAmount::create([
                    'fee_category_id' => $request->fee_category_id,
                    'class_id' => $request->class_id[$i],
                    'amount' => $request->amount[$i],
                ]);
            }
        }
        return redirect()->route('superadmin.view.fee.amount')->with(['message' => 'Fee Amount Inserted', 'alert-type' => 'success']);
    }

    // Fee Collection
    public function ManageFees(Request $request)
    {
        $sessions = AcademicSession::all();
        $classes = AcademicClass::all();
        $fee_categories = FeeCategory::all();
        
        $students = null;
        $category = null;
        
        if ($request->isMethod('post')) {
            $studentsRel = PromotionStdRel::where('academic_session_id', $request->session_id)
                ->where('class_id', $request->class_id)
                ->when($request->section_id, function($q) use ($request) {
                    $q->where('section_id', $request->section_id);
                })->get();
            
            $students = Student::whereIn('id', $studentsRel->pluck('student_id'))->get();
            $category = FeeCategory::find($request->fee_category_id);
            
            foreach($students as $student) {
                // Attach the basic fee amount for this class and category
                $feeAmount = FeeAmount::where('fee_category_id', $request->fee_category_id)
                    ->where('class_id', $request->class_id)
                    ->first();
                $student->basic_fee = $feeAmount->amount ?? 0;
                
                // Check if already paid
                $student->paid_record = StudentFee::where('student_id', $student->id)
                    ->where('academic_session_id', $request->session_id)
                    ->where('fee_category_id', $request->fee_category_id)
                    ->when($request->month, function($q) use ($request) {
                        $q->where('month', $request->month);
                    })->first();
            }
        }
        
        return view('superadmin.fees.manage_fees', compact('sessions', 'classes', 'fee_categories', 'students', 'category', 'request'));
    }

    public function StoreStudentFee(Request $request)
    {
        $total_amount = $request->fee_amount - $request->discount_amount - $request->scholarship_amount;
        $due_amount = $total_amount - $request->paid_amount;
        
        StudentFee::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'academic_session_id' => $request->session_id,
                'fee_category_id' => $request->fee_category_id,
                'month' => $request->month,
            ],
            [
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'fee_amount' => $request->fee_amount,
                'discount_amount' => $request->discount_amount,
                'scholarship_amount' => $request->scholarship_amount,
                'total_amount' => $total_amount,
                'paid_amount' => $request->paid_amount,
                'due_amount' => $due_amount,
                'date' => $request->date,
            ]
        );
        
        return response()->json(['status' => 'success', 'message' => 'Payment Success']);
    }

    // Fee Report
    public function FeeReport(Request $request)
    {
        $sessions = AcademicSession::all();
        $classes = AcademicClass::all();
        $category = FeeCategory::all();
        
        $reportData = null;
        if ($request->isMethod('post')) {
            $reportData = StudentFee::with(['student', 'category'])
                ->where('academic_session_id', $request->session_id)
                ->where('class_id', $request->class_id)
                ->when($request->fee_category_id, function($q) use ($request) {
                    $q->where('fee_category_id', $request->fee_category_id);
                })
                ->when($request->month, function($q) use ($request) {
                    $q->where('month', $request->month);
                })->get();
        }
        
        return view('superadmin.fees.fee_report', compact('sessions', 'classes', 'category', 'reportData', 'request'));
    }

    public function StudentFees()
    {
        $user = auth()->user();
        $student = Student::where('user_auth_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->back()->with(['message' => 'Student record not found.', 'alert-type' => 'error']);
        }

        // Get student's current enrollment
        $promotion = PromotionStdRel::where('student_id', $student->id)
            ->where('status', 'active')
            ->first();

        if (!$promotion) {
            return redirect()->back()->with(['message' => 'Active enrollment not found.', 'alert-type' => 'error']);
        }

        // Get all fee amounts for the student's current class
        $feeAmounts = FeeAmount::with('category')
            ->where('class_id', $promotion->class_id)
            ->get();

        // Get student's payment history
        $paymentHistory = StudentFee::with('category')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        // Calculate totals
        $totalPayable = $paymentHistory->sum('total_amount');
        $totalPaid = $paymentHistory->sum('paid_amount');
        $totalDue = $paymentHistory->sum('due_amount');

        return view('student.fees.index', compact('student', 'promotion', 'feeAmounts', 'paymentHistory', 'totalPayable', 'totalPaid', 'totalDue'));
    }
}
