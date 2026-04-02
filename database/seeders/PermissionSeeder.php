<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;


class PermissionSeeder extends Seeder{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $permissions = [
            'employee.create',
            'employee.edit',
            'employee.delete',
            'employee.view',

            'department.create',
            'department.edit',
            'department.delete',
            'department.view',

            'role.create',
            'role.edit',
            'role.delete',
            'role.view',

            'leave.apply',
            'leave.approve',
            'leave.reject',
            'leave.view',
            
            'users.edit',
            'users.view',

            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission,
                        'guard_name' => 'web'
]);
        }
    }
}
