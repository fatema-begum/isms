<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AcademicClass extends Model
{
    use HasFactory;
    protected $table = 'academic_classes';
    protected $fillable = [
        'class_name',
        'class_code',
    ];
}