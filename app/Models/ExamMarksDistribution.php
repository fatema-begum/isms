<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamMarksDistribution extends Model
{
    protected $table = 'exam_marks_distributions';
    protected $fillable = [
        'marks_distributions_name',
        'marks_alloted',
    ];
}
