<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AcademicSection extends Model
{
    use HasFactory;
    protected $table = 'academic_sections';
    protected $fillable = [
        'section_name',
        'class_id',
    ];

    public function academicSectionToClass()
    {
        return $this->belongsTo(AcademicClass::class, 'class_id');
    }
}
