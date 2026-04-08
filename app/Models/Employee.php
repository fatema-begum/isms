<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;
    protected $table = 'employees';
    protected $fillable = [
        'emp_id',
        'emp_name',
        'emp_gender',
        'emp_date_of_birth',
        'emp_religion',
        'emp_present_address',
        'emp_permanent_address',
        'emp_qualification',
        'emp_joining_date',
        'emp_starting_salary',
        'emp_phone',
        'emp_address',
        'emp_short_bio',
        'emp_designation_id',
        'emp_department_id',
        'emp_type',
        'emp_job_type',
        'emp_user_id',
        'emp_image',
        'emp_document',
        'emp_status',
    ];

    public function empToDesignation()
    {
        return $this->belongsTo(Designation::class, 'emp_designation_id');
    }

    public function empToDepartment()
    {
        return $this->belongsTo(Department::class, 'emp_department_id');
    }
}
