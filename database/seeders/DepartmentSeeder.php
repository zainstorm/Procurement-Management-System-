<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'department_name' => 'Operations / Fleet Management',
                'code' => 'OPS',
            ],
            [
                'department_name' => 'Sales & Customer Support',
                'code' => 'SALES',
            ],
            [
                'department_name' => 'Accounts & Finance',
                'code' => 'FIN',
            ],
            [
                'department_name' => 'Drivers Management',
                'code' => 'DRV',
            ],
            [
                'department_name' => 'Maintenance',
                'code' => 'MNT',
            ],
            [
                'department_name' => 'HR',
                'code' => 'HR',
            ],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(
                ['code' => $department['code']],
                ['department_name' => $department['department_name']]
            );
        }
    }
}
