<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    protected $table = 'students';
    protected $fillable = [
        'student_name',
        'student_id',
        'father_name',
        'mother_name',
        'date_of_birth',
        'gender',
        'blood_group',

        'present_address',
        'permanent_address',
        'father_phone_number',
        'mother_phone_number',
        
        'emergency_contact_name',
        'student_image',
        'admission_date',
        'sibling_information',
        'user_auth_id',
    ];

    public function promotions()
    {
        return $this->hasMany(PromotionStdRel::class, 'student_id');
    }

    
    
}
