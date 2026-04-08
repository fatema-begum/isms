<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AcademicSubject extends Model
{
    use HasFactory;
    protected $table = 'academic_subjects';
    protected $fillable = [
        'subject_name',
        'subject_code',
        'subject_pass_marks',
        'subject_full_marks',
        'class_id',
    ];

    public function academicSubjectToClass()
    {
        return $this->belongsTo(AcademicClass::class, 'class_id');
    }
}
