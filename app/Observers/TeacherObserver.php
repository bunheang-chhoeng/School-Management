<?php

namespace App\Observers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class TeacherObserver
{
    public function created(Teacher $teacher): void
    {
        $user = User::create([
            'name'     => $teacher->name,
            'email'    => $teacher->email,
            'password' => Hash::make('123456'), // default password
        ]);

        $user->assignRole('teacher');

        $teacher->updateQuietly(['user_id' => $teacher->id]);
    }
}
