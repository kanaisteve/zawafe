<?php

namespace Database\Seeders;

use App\Models\Challenge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChallengeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Challenge 1
        Challenge::Create([
            'title' => 'Dilapidated and inadequate infrastructure',
            'description' => 'All CUs inherited dilapidated and inadequate (design capacity) infrastructure from the Local Authorities. To compound this, the rate of urbanisation and population growth has not been matched by the rate of infrastructural development, specifically for water supply and sanitation, thereby impacting negatively on service delivery. There has been Government investment and external support from Cooperating Partners to address this, albeit inadequate. Investment towards sanitation projects has been particularly negligible. Further, inadequate co-ordination in developmental planning has resulted in the allocation of plots without first providing the necessary services, such as roads, water and sewerage reticulation systems. This has contributed to indiscriminate drilling of boreholes by individuals and companies, thereby depleting underground water',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // Challenge 2
        Challenge::Create([
            'title' => 'Power outages',
            'description' => 'Increased power supply outages and high/low voltages have continued to adversely affect service provision in terms of reduced service hours and revenue. This has had a ripple effect of decreased consumer confidence in service delivery and is aggravated by lack of adequate water storage facilities to mitigate the effect of power outages.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // Challenge 3
        Challenge::Create([
            'title' => 'Inadequate commercial orientation',
            'description' => 'The decision to commercialise the sector was premised on the need to have financially viable WSS institutions managed by business-oriented professionals. However, the CUs still do not adequately treat the provision of water supply and sewerage services as a business. This has contributed to the slow improvement in service delivery. Uncollected debt bills from customers were over K390 million while CUs owed about K590 million as at 31st December 2014. This indicates poor working capital management.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // Challenge 4
        Challenge::Create([
            'title' => 'Poor project management',
            'description' => 'Poor workmanship aggravated by inadequate capacity in the human resource to supervise technical projects has led to delayed completion of projects and wastage of financial resources. As a consequence, access to water supply and sanitation services and revenue to the CUs has been deferred.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // Challenge 5
        Challenge::Create([
            'title' => 'Pollution and diminishing of raw water resources',
            'description' => 'Pollution of raw water sources especially on the Copperbelt Province due to mining activities has increased the cost of production. Diminishing of both underground and surface raw water resources, mainly as a consequence of anthropogenic and climate viability effects, have resulted in water supply interruptions in a number of places.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // Challenge 6
        Challenge::Create([
            'title' => 'Poor asset management',
            'description' => 'CUs have inadequate maintenance management systems of their assets. Water and sanitation network data, maps and asset registers are either not in place /incomplete or not updated. There has also been poor implementation of maintenance management systems where in place',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);

        // Challenge 7
        Challenge::Create([
            'title' => 'Low focus on sanitation service delivery',
            'description' => 'There has generally been more focus on water supply service improvement in comparison to sanitation. This is evidenced in the low coverage figure for sanitation at 60.7% in comparison to 83.8% for water supply by December 2014. In addition, the multiple players in onsite sanitation and solid waste management pose a challenge for coordination. Further, the level of investment involved has been perceived as a hindrance as construction of sewerage infrastructure requires up to three times the investment required for water infrastructure.',
            'user_id' => 1,
            'organization_id' => 1,
            'strategic_plan_id' => 4,
        ]);
    }
}
