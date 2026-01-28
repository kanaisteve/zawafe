<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\StrategicPlan;

class StrategicPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        StrategicPlan::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'period' => '2007-2009',
            'vision' => 'Sound and sustainaable water supply and sanitaion services for all.',
            'mission' => 'NWASCO\'s mission is to regulate the services of the provision of the water supply and sanitaion focusing particularly on: Promotion of efficient and sustainable service delivery, promotion of extension of services of un-served areas and protection of consumers.',
        ]);

        StrategicPlan::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'period' => '2009-2012',
            'mandate' => 'The National WSS Council (NWASCO) was established under the WSS Act No. 28 of 1997 (as amended by Act No. 10 of 2005); with the core mandate to regulate the provision of WSS services in Zambia.',
            'vision' => 'A world-class Regulator of Water Supply and Sanitation Services',
        ]);

        StrategicPlan::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'period' => '20013-2015',
            'mandate' => 'The National WSS Council (NWASCO) was established under the WSS Act No. 28 of 1997 (as amended by Act No. 10 of 2005); with the core mandate to regulate the provision of WSS services in Zambia.',
            'vision' => 'A world-class Regulator of Water Supply and Sanitation Services',
        ]);

        StrategicPlan::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'period' => '2016-2020',
            'mandate' => 'The National WSS Council (NWASCO) was established under the WSS Act No. 28 of 1997 (as amended by Act No. 10 of 2005); with the core mandate to regulate the provision of WSS services in Zambia.',
            'vision' => 'A world-class Regulator of Water Supply and Sanitation Services',
        ]);

        StrategicPlan::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'period' => '2021-2025',
            'mandate' => 'The National WSS Council (NWASCO) was established under the WSS Act No. 28 of 1997 (as amended by Act No. 10 of 2005); with the core mandate to regulate the provision of WSS services in Zambia.',
            'vision' => 'A world-class Regulator of Water Supply and Sanitation Services',
            'mission' => 'To effectively regulate the provision of water supply and sanitation that ensure safe, adequate, efficient and sustainable service delivery for all',
            'commitment' => 'We commit to collectively and individually undertake the implementation of this strategic plan through effective collaboration with all our various stakeholders leveraging on our experienced, multi-talented and skilled staff. Through teamwork, we further commit to creating a conducive and all-inclusive environment for all staff and stakeholders in our sector to achieve our objectives through goal congruence whilst upholding our core values at all times.',
        ]);
    }
}
