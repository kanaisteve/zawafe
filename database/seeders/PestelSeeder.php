<?php

namespace Database\Seeders;

use App\Models\PESTEL;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PestelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // PESTEL 1
        PESTEL::Create([
            'name' => 'Political',
            'description' => 'The current political environment is stable. The Government has committed to prioritise WSS and there is a strong focus on implementing the decentralisation policy. General elections will be held in the year 2016 and Government changes could have implication on existing policies for the water sector.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // PESTEL 2
        PESTEL::Create([
            'name' => 'Economic',
            'description' => 'The macroeconomic environment is fluctuating with inflation rates, exchange rates and interest rates on the rise and may adversely affect the cost of doing business.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // PESTEL 3
        PESTEL::Create([
            'name' => 'Social',
            'description' => 'Communities continue to demonstrate little care for the environment and vandalism of WSS infrastructure is rampant. Poor water use practices by consumers, encroachment of settlements and livelihood activities around WSS facilities have affected strategic water zones. This has affected the quality and availability of water. The low focus on sanitation in general has resulted in insufficient interventions',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // PESTEL 4
        PESTEL::Create([
            'name' => 'Technological',
            'description' => 'There is an adaptation of new technologies for WSS service delivery such as pre-paid meters for water supply and advanced leak detection equipment. However, the wastewater treatment technologies and infrastructure are currently unable to cope with the ever increasing loads of sewage. If attention is not paid to this area, the resultant effect will be deterioration in the quality of the environment and freshwater resources and aquatic biodiversity. There is still a need to adopt technologies that will reduce the cost of service delivery such as installing storage facilities. Recent frequent power outages have adversely affected WSS service delivery hence CUs need to find alternative forms of energy. ',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // PESTEL 5
        PESTEL::Create([
            'name' => 'Environmental',
            'description' => 'The legal environment around the water sector is well defined with institutional roles clearly stipulated; though a few areas still have to be addressed in terms of mandate in particular aspects, such as water quality. The revision of the WSS Act of 1997 was started in 2014 along with the development of regulations for the sector. These were awaiting process for enactment. The Constitution has been under revision and the current draft recognises water as a human right which will need to be incorporated if adopted. ',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // PESTEL 6
        PESTEL::Create([
            'name' => 'Legal',
            'description' => 'The impacts of global warming and climate change on the country’s water resources are yet to be fully assessed. There is urgent need to integrate/mainstream climate change and global warming in water and begin to formulate adaptive rather than reactive policies. Pollution of water sources is still rampant, especially in towns where there is high industrial activity. Groundwater is at risk of pollution through poorly constructed onsite sanitation facilities.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // PESTEL 7
        PESTEL::Create([
            'name' => 'Political',
            'description' => '',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
        ]);

        // PESTEL 8
        PESTEL::Create([
            'name' => 'Economic',
            'description' => '',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
        ]);

        // PESTEL 9
        PESTEL::Create([
            'name' => 'Social',
            'description' => '',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
        ]);

        // PESTEL 10
        PESTEL::Create([
            'name' => 'Technological',
            'description' => '',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
        ]);

        // PESTEL 11
        PESTEL::Create([
            'name' => 'Environmental',
            'description' => '',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
        ]);

        // PESTEL 12
        PESTEL::Create([
            'name' => 'Legal',
            'description' => '',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 5,
        ]);
    }
}
