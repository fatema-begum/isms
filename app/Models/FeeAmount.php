<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeAmount extends Model
{
    protected $fillable = ['fee_category_id', 'class_id', 'amount'];

    public function category()
    {
        return $this->belongsTo(FeeCategory::class, 'fee_category_id', 'id');
    }

    public function student_class()
    {
        return $this->belongsTo(AcademicClass::class, 'class_id', 'id');
    }
}
