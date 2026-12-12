<?php

namespace Database\Seeders;

use App\Models\PESTELNegativeFactor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PestelNegativeFactorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // PESTEL Negative Factor 1
        PESTELNegativeFactor::Create([
            'name' => 'Possible Political interference in enforcing some instruments',
            'user_id' => 1,
            'pestel_id' => 7,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 2
        PESTELNegativeFactor::Create([
            'name' => 'Hesitation to allow setting of cost reflective tariffs',
            'user_id' => 1,
            'pestel_id' => 7,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 3
        PESTELNegativeFactor::Create([
            'name' => 'Mixed messaging by politicians especially at community level.',
            'user_id' => 1,
            'pestel_id' => 7,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 4
        PESTELNegativeFactor::Create([
            'name' => 'Some CUs inability to break even- will impact negatively on NWASCOs reliance on license fees.',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 5
        PESTELNegativeFactor::Create([
            'name' => 'Inflation; inflationary increases will result in a continued upward spiral of operating costs for the institution, thus, adversely affecting the Institution\’s ability to execute its mandate',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 6
        PESTELNegativeFactor::Create([
            'name' => 'Continued Government contractual fiscal policy may adversely affect their grant disbursement to NWASCO on which the institution relies to meet some of its operational costs',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 7
        PESTELNegativeFactor::Create([
            'name' => 'High exchange rate; results in increased operational costs that are dependent on foreign currency such as fuel, maintenance of NIS and promotional materials done from outside',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 8
        PESTELNegativeFactor::Create([
            'name' => 'Mindset change to accept and improve on onsite sanitation: rural & urban (Tradition values concerning FSM)',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 9
        PESTELNegativeFactor::Create([
            'name' => 'Perception that water is not an economic good leading to unsustainable operations',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);


        // PESTEL Negative Factor 10
        PESTELNegativeFactor::Create([
            'name' => 'Sparsely populated rural areas leading to challenges in regulation',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 11
        PESTELNegativeFactor::Create([
            'name' => 'Lack of accountability in data collection due to use of non-paid volunteers',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 12
        PESTELNegativeFactor::Create([
            'name' => 'Difficult in compelling communities to switch to safely managed sanitation (FSM)',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 13
        PESTELNegativeFactor::Create([
            'name' => 'Inconsistent awareness of hygiene promotional campaigns',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 14
        PESTELNegativeFactor::Create([
            'name' => 'Limited Internet connectivity and availability in Rural areas',
            'user_id' => 1,
            'pestel_id' => 10,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 15
        PESTELNegativeFactor::Create([
            'name' => 'Poor record keeping of the RWSS data by Local Authorities.',
            'user_id' => 1,
            'pestel_id' => 10,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 16
        PESTELNegativeFactor::Create([
            'name' => 'No mechanism (system) to collect data from rural areas',
            'user_id' => 1,
            'pestel_id' => 10,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 17
        PESTELNegativeFactor::Create([
            'name' => 'Lack of OSS standards - NWASCO will struggle to ensure CUs improve on coverage',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 18
        PESTELNegativeFactor::Create([
            'name' => 'Dwindling water resources',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 19
        PESTELNegativeFactor::Create([
            'name' => 'Climate change',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 20
        PESTELNegativeFactor::Create([
            'name' => 'Pollution of water resources',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 21
        PESTELNegativeFactor::Create([
            'name' => 'Poorly constructed On site sanitation facilities',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 22
        PESTELNegativeFactor::Create([
            'name' => 'Delay in appointing new boards after expiry of existing boards',
            'user_id' => 1,
            'pestel_id' => 12,
            'organization_id' => 1,
        ]);

        // PESTEL Negative Factor 23
        PESTELNegativeFactor::Create([
            'name' => 'Misunderstanding that water should not be paid for; that it is a human right.',
            'user_id' => 1,
            'pestel_id' => 12,
            'organization_id' => 1,
        ]);
    }
}
