<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    protected $fillable = [
        'academic_session_id', 'class_id', 'section_id', 'student_id', 
        'fee_category_id', 'month', 'fee_amount', 'discount_amount', 
        'scholarship_amount', 'total_amount', 'paid_amount', 'due_amount', 'date'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(FeeCategory::class, 'fee_category_id', 'id');
    }
}
