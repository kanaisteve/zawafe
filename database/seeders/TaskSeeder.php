<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // =============================== ICT Department

        // Task 1
        Task::Create([
            'name' => 'Update mWater Questionaire for WASH Survey',
            'slug' => Str::slug('Update mWater Questionaire for WASH Survey'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 2,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'work-in-progress',
            'start_date' => '2025-01-01',
            'due_date' => '2025-01-28',
        ]);

        // Task 2
        Task::Create([
            'name' => 'Reconfigure NWASCO network and produce Network register',
            'slug' => Str::slug('Reconfigure NWASCO network and produce Network register'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 13,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'upcoming',
            'start_date' => '2025-01-01',
            'due_date' => '2025-01-28',
        ]);

        // Task 3
        Task::Create([
            'name' => 'Develop user manuals for MyWatSan Quick Fix',
            'slug' => Str::slug('Develop user manuals for MyWatSan Quick Fix'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 1,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'work-in-progress',
            'start_date' => '2025-01-01',
            'due_date' => '2025-01-28',
        ]);

        // Task 4
        Task::Create([
            'name' => 'Develop APIs for MyWatSan Quick Fix',
            'slug' => Str::slug('Develop APIs for MyWatSan Quick Fix'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 1,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'work-in-progress',
            'start_date' => '2025-01-01',
            'due_date' => '2025-01-30',
        ]);

        // Task 5
        Task::Create([
            'name' => 'Upgrade backend features for the ZAWAFE platform',
            'slug' => Str::slug('Upgrade backend features for the ZAWAFE platform'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 5,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'upcoming',
            'start_date' => '2025-01-01',
            'due_date' => '2025-01-31',
        ]);

        // Task 6
        Task::Create([
            'name' => 'Upgrade backend features for the Peer-to-Peer platform',
            'slug' => Str::slug('Upgrade backend features for the Peer-to-Pee platform'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 4,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'medium',
            'status' => 'upcoming',
            'start_date' => '2025-02-01',
            'due_date' => '2025-02-14',
        ]);

        // Task 7
        Task::Create([
            'name' => 'Check software (MS Office & Antivirus) on all NWASCO computers',
            'slug' => Str::slug('Check software (MS Office & Antivirus) on all NWASCO computers'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 13,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'upcoming',
            'start_date' => '2025-02-01',
            'due_date' => '2025-02-28',
        ]);

        // Task 8
        Task::Create([
            'name' => 'Setup and configure the backup finance server',
            'slug' => Str::slug('Setup and configure the backup finance server'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 14,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'high',
            'status' => 'upcoming',
            'start_date' => '2025-02-01',
            'due_date' => '2025-02-28',
        ]);

        // Task 9
        Task::Create([
            'name' => 'Coordinate, review, & document all processes in dev. of IMIS',
            'slug' => Str::slug('Coordinate, review, & document all processes in dev. of IMIS'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 14,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'medium',
            'status' => 'upcoming',
            'start_date' => '2025-03-01',
            'due_date' => '2025-03-24',
        ]);

        // Task 10
        Task::Create([
            'name' => 'Develop the user interface for NWASCO\' internal ERP system',
            'slug' => Str::slug('Develop the user interface for NWASCO\' internal ERP system'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 12,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'medium',
            'status' => 'upcoming',
            'start_date' => '2025-03-01',
            'due_date' => '2025-03-26',
        ]);

        // Task 11
        Task::Create([
            'name' => 'Conduct user testing for the internal ERP',
            'slug' => Str::slug('Conduct user testing for the internal ERP'),
            'user_id' => 1,
            'assigned_to' => 1,
            'project_id' => 12,
            'urgency' => 'urgent-and-important',
            'description' => '',
            'priority' => 'medium',
            'status' => 'upcomig',
            'start_date' => '2025-03-01',
            'due_date' => '2025-03-28',
        ]);
    }
}
