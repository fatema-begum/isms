<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamMarks extends Model
{
    protected $table = 'exam_marks';
    protected $fillable = [
        'promotion_std_relation_id',
        'subject_id',
        'student_id',
        'exam_id',
        'marks_distribution_id',
        'marks_obtained',
        'total_marks',
    ];

    public function promotionStdRelation() {
        return $this->belongsTo(PromotionStdRel::class, 'promotion_std_relation_id', 'id');
    }

    public function subject() {
        return $this->belongsTo(AcademicSubject::class, 'subject_id', 'id');
    }

    public function student() {
        return $this->belongsTo(Student::class, 'student_id', 'id');
    }

    public function exam() {
        return $this->belongsTo(Exam::class, 'exam_id', 'id');
    }

    public function marksDistribution() {
        return $this->belongsTo(ExamMarksDistribution::class, 'marks_distribution_id', 'id');
    }
}
