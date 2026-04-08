<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamGrading extends Model
{
    protected $table = 'exam_gradings';
    protected $fillable = [
        'grade_name',
        'grade_point',
        'mark_form',
        'mark_upto',
        'result_note',
    ];
}
