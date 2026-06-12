<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class ParentModel extends Model
{
    protected $table = 'parents';
    
    protected $fillable = ['student_id', 'name', 'phone','relationship'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}

