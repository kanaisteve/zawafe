<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\TaskCategory;

class TaskCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TaskCategory::Create([
            'name' => 'Documentation',
            'slug' => Str::slug('Documentation'),
            'task_type_id' => 1,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Meetings',
            'slug' => Str::slug('Meetings'),
            'task_type_id' => 1,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Logistics',
            'slug' => Str::slug('Logistics'),
            'task_type_id' => 1,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Purchase of Equipment',
            'slug' => Str::slug('Purchase of Equipment'),
            'task_type_id' => 1,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Server Check',
            'slug' => Str::slug('Server Check'),
            'task_type_id' => 2,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Internet Check',
            'slug' => Str::slug('Internet Check'),
            'task_type_id' => 2,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Network Performance',
            'slug' => Str::slug('Network Performance'),
            'task_type_id' => 2,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'System Backups',
            'slug' => Str::slug('System Backups'),
            'task_type_id' => 2,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Personnel Management',
            'slug' => Str::slug('Personnel Management'),
            'task_type_id' => 5,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Training',
            'slug' => Str::slug('Training'),
            'task_type_id' => 5,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Hiring',
            'slug' => Str::slug('Hiring'),
            'task_type_id' => 5,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Network Performance Report',
            'slug' => Str::slug('Network Performance Report'),
            'task_type_id' => 9,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Setting New Infrastructure',
            'slug' => Str::slug('Setting New Infrastructure'),
            'task_type_id' => 9,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'System Maintenance',
            'slug' => Str::slug('System Maintenance'),
            'task_type_id' => 10,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Backup',
            'slug' => Str::slug('Backup'),
            'task_type_id' => 10,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Equipment Maintenance',
            'slug' => Str::slug('Equipment Maintenance'),
            'task_type_id' => 10,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Troubleshooting User Issues',
            'slug' => Str::slug('Troubleshooting User Issues'),
            'task_type_id' => 11,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Fixing Bugs',
            'slug' => Str::slug('Fixing Bugs'),
            'task_type_id' => 11,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Responding to Helpdesk Tickets',
            'slug' => Str::slug('Responding to Helpdesk Tickets'),
            'task_type_id' => 11,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Web Development',
            'slug' => Str::slug('Web Development'),
            'task_type_id' => 12,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Mobile Development',
            'slug' => Str::slug('Mobile Development'),
            'task_type_id' => 12,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'API Development',
            'slug' => Str::slug('API Development'),
            'task_type_id' => 12,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Enterprise Resource Planning (ERP) Development',
            'slug' => Str::slug('Enterprise Resource Planning (ERP) Development'),
            'task_type_id' => 12,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Database Development',
            'slug' => Str::slug('Database Development'),
            'task_type_id' => 12,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Market Research',
            'slug' => Str::slug('Market Research'),
            'task_type_id' => 16,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'User Research',
            'slug' => Str::slug('User Research'),
            'task_type_id' => 16,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        TaskCategory::Create([
            'name' => 'Technical Research',
            'slug' => Str::slug('Technical Research'),
            'task_type_id' => 16,
            'user_id' => 1,
            'company_id' => 1,
        ]);
    }
}
