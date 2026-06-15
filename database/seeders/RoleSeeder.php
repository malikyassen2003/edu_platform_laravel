<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create or get permissions
        $permissions = [
            'manage courses',
            'manage students',
            'assign marks',
            'view marks',
            'chat',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create or get roles
        $teacherRole = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // Assign permissions to roles
        $teacherRole->givePermissionTo(Permission::all());
        $studentRole->givePermissionTo('chat');

        
    // ربط أدوار تلقائي (مثال)
    $teacherUser = \App\Models\User::find(1); // استبدل 1 بـ ID المعلم
    if ($teacherUser) {
        $teacherUser->assignRole('teacher');
    }
    $studentUser = \App\Models\User::find(2); // استبدل 2 بـ ID الطالب
    if ($studentUser) {
        $studentUser->assignRole('student');
    }
    }

    
}