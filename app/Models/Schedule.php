<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    public static function timeSlots(): array
    {
        return [
            ['label' => '8:00-9:00', 'start' => '08:00:00', 'end' => '09:00:00'],
            ['label' => '9:00-10:00', 'start' => '09:00:00', 'end' => '10:00:00'],
            ['label' => '10:00-11:00', 'start' => '10:00:00', 'end' => '11:00:00'],
            ['label' => '11:00-12:00', 'start' => '11:00:00', 'end' => '12:00:00'],
            ['label' => '13:00-14:00', 'start' => '13:00:00', 'end' => '14:00:00'],
            ['label' => '14:00-15:00', 'start' => '14:00:00', 'end' => '15:00:00'],
            ['label' => '15:00-16:00', 'start' => '15:00:00', 'end' => '16:00:00'],
            ['label' => '16:00-17:00', 'start' => '16:00:00', 'end' => '17:00:00'],
        ];
    }

    protected $fillable = [
        'class_id',
        'subject_id',
        'teacher_id',
        'day',
        'start_time',
        'end_time',
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
