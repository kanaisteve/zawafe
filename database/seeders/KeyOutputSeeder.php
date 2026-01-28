<?php

namespace Database\Seeders;

use App\Models\KeyOutput;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KeyOutputSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // ============================== 2021-2025

        // 1. Strategic Objective 1

        // 1.1 Key Output 1
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 10,
            'title' => 'Regulatory framework for RWSS Implemented',
            'total_budget' => '4,768,000',
        ]);

        // 1.2. Key Output 2
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 10,
            'title' => 'Regulatory framework for OSS & FSM Implemented',
            'total_budget' => '1,880,000',
        ]);

        // 1.3. Key Output 3
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 10,
            'title' => 'Strategic partnership created',
            'total_budget' => '1,880,000',
        ]);

        // 1.4. Key Output 4
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 10,
            'title' => 'Capacity Development',
            'total_budget' => '1,880,000',
        ]);

        // 2. Strategic Objective 2

        // 2.1. Key Output 5
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 11,
            'total_budget' => '2,425,000',
            'title' => 'Drive Improvement in WSS service coverage',
        ]);

        // 2.2. Key Output 6
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 11,
            'title' => 'Ensure Improved Quality and efficiency of Service',
            'total_budget' => '',
        ]);

        // 2.3. Key Output 7
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 11,
            'title' => 'Inclusive WSS service provision',
            'total_budget' => '250,000',
        ]);

        // 3. Strategic Objective 3

        // 3.1. Key Output 8
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 12,
            'title' => 'Enhanced financial sustainability for NWASCO',
            'total_budget' => '',
        ]);

        // 3.2. Key Output 9
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 12,
            'title' => 'Financial viable and Sustainable Commercial Utilities',
            'total_budget' => '',
        ]);

        // 4. Strategic Objective 4

        // 4.1. Key Output 10
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 13,
            'title' => 'Smooth transition of Board tenure',
            'total_budget' => '',
        ]);

        // 4.2. Key Output 11
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 13,
            'title' => 'Enhanced Accountability',
            'total_budget' => '',
        ]);

        // 4.3. Key Output 12
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 13,
            'title' => 'Enhanced corporate governance',
            'total_budget' => '',
        ]);

        // 5. Strategic Objective 5

        // 5.1. Key Output 13
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 14,
            'title' => 'Collection of key Data for decision making',
            'total_budget' => '',
        ]);

        // 5.2. Key Output 14
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 14,
            'title' => 'Enhanced Adherence to Service Level Guarantee by the CUs',
            'total_budget' => '',
        ]);

        // 6. Strategic Objective 6

        // 6.1. Key Output 15
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 15,
            'title' => 'Research and Development (R&D) undertaken to support policy implementation',
            'total_budget' => '',
        ]);

        // 6.2. Key Output 16
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 15,
            'title' => 'Enhanced innovation capacity for NWASCO and its staf',
            'total_budget' => '',
        ]);

        // 6.3. Key Output 17
        KeyOutput::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 15,
            'title' => 'Strengthened support towards policy analysis and implementation',
            'total_budget' => '',
        ]);
    }
}
