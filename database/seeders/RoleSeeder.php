<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $luwsiRoles = [
            'Super Admin',
            'Admin',
            'CEO',
            'Director',
            'Finance Manager',
            'Accountant',
            'Chief Operating Officer',
            'Chief Technical Officer',
            'Legal Officer',
            'Compliance Officer',
            'Human Resources',
            'IT Manager',
            'Accountant',
            'Customer Service',
            'Marketing',
            'Sales',
            'Secretary',
            'Logistics',
            'Driver',
            'Resource Center',
            'Procurement Officer',
            'Organizer',
            'Sponsor',
            'Partner',
            'Exhibitor',
            'Speaker',
            'Student',
            'Instructor',
            'Participant',
            'Receptionist',
            'Office Assistant',
            'Monitoring and Evaluation Officer',
            'Communications Officer',
            // 'Maid',
            // 'Gardener',
            // 'Graphic Designer',
            // 'Software Developer',
        ];

        foreach ($luwsiRoles as $role) {
            Role::Create([
                'name' => $role,
                'slug' => Str::slug($role),
                'user_id' => 1,
                'company_id' => 1,
            ]);
        }
    }
}
