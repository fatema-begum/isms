<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PromotionStdRel extends Model
{
    use HasFactory;
    protected $table = 'promotion_std_rels';
    protected $fillable = [
        'student_id',
        'academic_session_id',
        'class_id',
        'section_id',
        'status',
    ];
    
    public function promotionToSession()
    {
        return $this->belongsTo(AcademicSession::class, 'academic_session_id');
    }

    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class, 'academic_session_id');
    }


    public function promotionToStudent()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }


    public function promotionToClass()
    {
        return $this->belongsTo(AcademicClass::class, 'class_id');
    }


    public function promotionToSection()
    {
        return $this->belongsTo(AcademicSection::class, 'section_id');
    }

    
}
