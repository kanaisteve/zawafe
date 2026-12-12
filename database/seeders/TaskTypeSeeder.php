<?php

namespace Database\Seeders;

use App\Models\TaskType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TaskTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $task_goals = [
        //     'Business Continuity Tasks: Tasks that ensure operations run smoothly (e.g., disaster recovery planning, backup testing',
        //     'Compliance and Security Tasks: Tasks related to meeting regulations or ensuring cybersecurity (e.g., audits, implementing new security protocols).',
        //     'nnovation Tasks: Tasks related to driving innovation or improvements (e.g., researching new technology, experimenting with automation)',
        // ];

        TaskType::Create([ // 1
            'name' => 'Administrative',
            'slug' => Str::slug('Administrative'),
            'description' => 'Tasks involving documentation, reporting, or managing resources (e.g purchasing equipment, tracking budgets)',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 1,
        ]);

        TaskType::Create([ // 2
            'name' => 'Operational',
            'slug' => Str::slug('Operational'),
            'description' => 'Day-to-day tasks that keep systems running smoothly (e.g. server checks (monitoring servers), monitoring network performance, system backups)',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 1,
        ]);

        TaskType::Create([ // 3
            'name' => 'Finance',
            'slug' => Str::slug('Finance'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 1,
        ]);

        TaskType::Create([ // 4
            'name' => 'Accounts',
            'slug' => Str::slug('Accounts'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 2,
        ]);

        TaskType::Create([ // 5
            'name' => 'Human Resources',
            'slug' => Str::slug('Human Resources'),
            'description' => 'Tasks related to personnel management, hiring, or training.',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 9,
        ]);

        TaskType::Create([ // 6
            'name' => 'Marketing',
            'slug' => Str::slug('Marketing'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 4,
        ]);

        TaskType::Create([ // 7
            'name' => 'Sales',
            'slug' => Str::slug('Sales'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 1,
        ]);

        TaskType::Create([ // 8
            'name' => 'Customer Service',
            'slug' => Str::slug('Customer Service'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 10,
        ]);

        TaskType::Create([ // 9
            'name' => 'IT/Technical',
            'slug' => Str::slug('IT/Technical'),
            'description' => 'Tasks related to technical support, system maintenance, network performance reports or setting new infrastructure)',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 7,
        ]);

        TaskType::Create([ // 10
            'name' => 'Maintenance',
            'slug' => Str::slug('Maintenance'),
            'description' => 'For tasks related to system or equipment maintenance.',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 7,
        ]);

        TaskType::Create([ // 11
            'name' => 'Support/Helpdesk',
            'slug' => Str::slug('Support/Helpdesk'),
            'description' => 'User or client support or maintenance issues (e.g., troubleshooting user issues, fixing bugs, responding to helpdesk tickets).',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 7,
        ]);

        TaskType::Create([ // 12
            'name' => 'Development',
            'slug' => Str::slug('Development'),
            'description' => 'Tasks focused on improvements, enhancements, or new implementations (e.g., deploying new software, system integrations).',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 7,
        ]);

        TaskType::Create([ // 13
            'name' => 'Events',
            'slug' => Str::slug('Events'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 1,
        ]);

        TaskType::Create([ // 14
            'name' => 'Inspectorate',
            'slug' => Str::slug('Inspectorate'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 11,
        ]);

        TaskType::Create([ // 15
            'name' => 'Procurement',
            'slug' => Str::slug('Procurement'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 8,
        ]);

        TaskType::Create([ // 16
            'name' => 'Research and Development',
            'slug' => Str::slug('Research and Development'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 6,
        ]);

        TaskType::Create([ // 17
            'name' => 'Legal',
            'slug' => Str::slug('Legal'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'department_id' => 12,
        ]);
    }
}
