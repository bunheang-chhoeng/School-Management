<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $teacher = Role::firstOrCreate(['name' => 'teacher']);

        // Admin gets everything
        $admin->syncPermissions(Permission::all());

        // Teacher only attendance marking
        $teacher->syncPermissions([
            'attendance.mark',
            'score.mark'
        ]);
    }
}
