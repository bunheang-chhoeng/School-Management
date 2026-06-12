<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Subject extends Model
{
     protected $fillable = ['name','code','description'];

        public function classes(): BelongsToMany
    {
        return $this->belongsToMany(ClassModel::class, 'class_subject', 'subject_id', 'class_id')
                    ->withTimestamps();
    }

     public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'subject_teacher', 'subject_id', 'teacher_id')
                    ->withTimestamps();
    }
    public function scores(){
        return $this->hasMany(Score::class, 'subject_id');
    }

    public function schedules()
{
    return $this->hasMany(\App\Models\Schedule::class);
}
}
