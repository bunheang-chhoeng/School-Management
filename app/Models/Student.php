<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = [
        'name',
        'gender',
        'dob',
        'phone',
        'address',
    ];

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(ClassModel::class, 'class_student', 'student_id', 'class_id')
            ->withTimestamps();
    }
    public function attendances()
    {
    return $this->hasMany(Attendance::class);
    }
    public function scores()
    {
        return $this->hasMany(Score::class);
    }
    public function parents()
    {
        return $this->hasMany(ParentModel::class, 'student_id');
    }

}
