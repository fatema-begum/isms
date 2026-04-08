<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AcademicSession extends Model
{
    use HasFactory;
    protected $table = 'acadamic_sessions';
    protected $fillable = [
        'session_name',
        'session_start_date',
        'session_end_date',
        'status',
    ];
}
