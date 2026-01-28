<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StrategyObjective;

class StrategicObjectiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // A. Strategic Plan 2007-2009
        
        // 1. Strategic Objective 1
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 1,
            'title' => 'Water supply and sanitation services are managed efficiently and sustainably. ',
        ]);

        // 2. Strategic Objective 2
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 1,
            'title' => 'The urban population in regulated areas has improved access to affordable water supply and sanitation services of acceptable quality thereby contributing to poverty reduction.',
        ]);

        // 3. Strategic Objective 3
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 1,
            'title' => 'Government is well advised and makes informed decisions on water supply and sanitation issues.',
        ]);

        // 4. Strategic Objective 4
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 1,
            'title' => 'Consumers are well informed and actively engaged in water and sanitation services issues.',
        ]);

        // 5. Strategic Objective 5
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 1,
            'title' => 'Consumers are well informed and actively engaged in water and sanitation services issues.',
        ]);

        // ==============================

        // B. Strategic Plan 2016-2020

        // 6. Strategic Objective 1
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
            'title' => 'To undertake continuous regulatory enhancement',
        ]);

        // 7. Strategic Objective 2
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
            'title' => 'To ensure enhanced efficiency and financial viability of commercial water utilities.',
        ]);

        // 8. Strategic Objective 3
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
            'title' => 'To ensure improved service delivery and sustainable sector progression',
        ]);

        // 9. Strategic Objective 4
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
            'title' => 'To improve operational efficiency and effectiveness of NWASCO',
        ]);

        // ==============================

        // C. Strategic Plan 2021-2025

        // 10. Strategic Objective 1
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
            'title' => 'To strengthen the capacity of NWASCO in order to implement regulation for rural water supply and sanitation and urban onsite sanitation service delivery',
            'perspective' => 'Internal Capacities',
        ]);

        // 11. Strategic Objective 2
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
            'title' => 'To effectively regulate water supply and sanitation service delivery in order to ensure improved and inclusive service provision',
            'perspective' => 'Access and inclusion',
        ]);

        // 12. Strategic Objective 3
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
            'perspective' => 'Resource Mobilisation',
            'title' => 'To mobilise financial and other resources in order to facilitate for effective operations of NWASCO and ensure financial sustainability of the commercial utilities',
        ]);

        // 13. Strategic Objective 4
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
            'title' => 'To promote good corporate governance in order to ensure that NWASCO and Commercial Utilities are accountable, transparent and efficient in their operations',
            'perspective' => 'Corporate Governance ',
        ]);

        // 14. Strategic Objective 5
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
            'title' => 'To enhance information management systems in order to ensure availability of up to date information for effective decision making',
            'perspective' => 'Information systems',
        ]);

        // 15. Strategic Objective 6
        StrategyObjective::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
            'title' => 'To coordinate and undertake research and development in order to generate innovation and information for evidence based sector policy formulation and implementation',
            'perspective' => 'Research, Development and Innovation',
        ]);
    }
}
