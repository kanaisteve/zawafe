<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * List of Department in a Business
         * ================================
         * 1. Finance Departments
         * 2. Accounting Department
         * 3. IT Department
         * 4. Marketing Department
         * 5. Sales Department
         * 6. Procurement
         * 7. Research and Development
         * 7. HR
         */

        Department::Create([ // 1
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Finance',
            'slug' => Str::slug('Finance'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 2
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Accounting',
            'slug' => Str::slug('Accounting'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 3
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Compliance',
            'slug' => Str::slug('Compliance'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 4
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Marketing',
            'slug' => Str::slug('Marketing'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 5
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Sales',
            'slug' => Str::slug('Sales'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 6
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Research and Development',
            'slug' => Str::slug('Research and Development'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 7
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'IT',
            'slug' => Str::slug('IT'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 8
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Procurement',
            'slug' => Str::slug('Procurement'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 9
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Human Resources',
            'slug' => Str::slug('Human Resources'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 10
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Customer Service',
            'slug' => Str::slug('Customer Service'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 11
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Inspectorate',
            'slug' => Str::slug('Inspectorate'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);

        Department::Create([ // 12
            'user_id' => 1,
            'company_id' => 1,
            'image' => '',
            'name' => 'Legal',
            'slug' => Str::slug('Legal'),
            'status' => 'published',
            'excerpt' => '',
            'description' => '',
        ]);
    }
}
