<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassRoutine extends Model
{
    use HasFactory;
    protected $table = 'class_routines';
    protected $fillable = [
        'session_id',
        'class_id',
        'section_id',
        'subject_id',
        'teacher_id',
        'class_day',
        'class_start_time',
        'class_end_time',
        'period_no',
        'room_no',
    ];

    public function classRoutineClass()
    {
        return $this->belongsTo(AcademicClass::class, 'class_id', 'id');
    }
    public function classRoutineSection()
    {
        return $this->belongsTo(AcademicSection::class, 'section_id', 'id');
    }
    public function classRoutineSubject()
    {
        return $this->belongsTo(AcademicSubject::class, 'subject_id', 'id');
    }
    public function classRoutineTeacher()
    {
        return $this->belongsTo(Employee::class, 'teacher_id', 'id');
    }
    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class, 'session_id', 'id');
    }
}