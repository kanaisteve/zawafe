<?php

namespace Database\Seeders;

use App\Models\StrategyGoal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StrategicGoalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // =============================== 2009-2012

        // 1. Strategic Objective 1
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 1,
            'title' => 'Apply all regulatory tools effectively, consistently, transparently and fairly on all service providers',
        ]);

        // 2. Strategic Objective 1
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 1,
            'title' => 'Encourage practices and behaviour among providers that contributes to improved efficiency and sustainability in management of WSS services',
        ]);

        // 3. Strategic Objective 2
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 2,
            'title' => 'Ensure that 5% of collections go towards the extension of services to un -served areas and 50% of sanitation collections are used for improvement and extension of sanitation services',
        ]);

        // 4. Strategic Objective 2
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 2,
            'title' => 'Support CUs access external financing with priority to extension of services.',
        ]);

        // 5. Strategic Objective 3
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 3,
            'title' => 'Ensure high quality and credible WSS services information is available that influences Government\’s decisions.',
        ]);

        // 6. Strategic Objective 3
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 3,
            'title' => 'Provide impartial, competent advice on the implementation of National Water Policy and contribute to the management of national and international water issues.',
        ]);

        // 7. Strategic Objective 4
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 4,
            'title' => 'Promote involvement of all stakeholders at all levels of decision-making in water supply and sanitation issues',
        ]);

        // 8. Strategic Objective 4
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 4,
            'title' => 'Dissemination of easily understandable information on WSS issues through the different media',
        ]);

        // 9. Strategic Objective 5
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 5,
            'title' => 'Build and maintain capacity and a culture of excellence and credibility, through human resource management and development.',
        ]);

        // 10. Strategic Objective 5
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 5,
            'title' => 'Promote professional interaction with providers',
        ]);

        // ============================== 2016-2020

        // 11. Strategic Objective 1
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 6,
            'title' => 'Develop New Regulatory Tools',
        ]);

        // 12. Strategic Objective 1
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 6,
            'title' => 'Improve Regulation of Sanitation/Wastewater',
        ]);

        // 13. Strategic Objective 1
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 6,
            'title' => 'Enhance Stakeholder Engagement for Enforcement/Compliance',
        ]);

        // 14. Strategic Objective 2
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 7,
            'title' => 'Enhance Financial Sustainability of CUs',
        ]);

        // 15. Strategic Objective 2
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 7,
            'title' => 'Ensure Operational Efficiency of CUs',
        ]);

        // 16. Strategic Objective 2
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 7,
            'title' => 'Promote Business Acumen and Improved Governance in the Sector',
        ]);

        // 17. Strategic Objective 3
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 8,
            'title' => 'Drive Improvement in Sector Performance',
        ]);

        // 18. Strategic Objective 3
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 8,
            'title' => 'Ensure Improved Quality of Service',
        ]);

        // 19. Strategic Objective 4
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 9,
            'title' => 'Increase Visibility of NWASCO to the Public',
        ]);

        // 20. Strategic Objective 4
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 9,
            'title' => 'Provide Specialised Support to the Sector through the Resource and Knowledge Centre',
        ]);

        // 21. Strategic Objective 4
        StrategyGoal::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'strategy_objective_id' => 9,
            'title' => 'Strengthen Institutional Capacity',
        ]);

        // ============================== 2016-2020

        // 22. Strategic Objective 1
        // StrategyGoal::Create([
        //     'user_id' => 1,
        //     'organization' => 1,
        //     'strategy_objective_id' => 10,
        //     'title' => 'Strengthen Institutional Capacity',
        // ]);

        // ============================== 2021-2025

        // 22. Strategic Objective 1
        // StrategyGoal::Create([
        //     'user_id' => 1,
        //     'organization' => 1,
        //     'strategy_objective_id' => 10,
        //     'title' => 'Strengthen Institutional Capacity',
        // ]);
    }
}
