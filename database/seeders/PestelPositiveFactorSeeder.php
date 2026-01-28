<?php

namespace Database\Seeders;

use App\Models\PESTELPositiveFactor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PestelPositiveFactorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // PESTEL Positive Factor 1
        PESTELPositiveFactor::Create([
            'name' => 'Mandate in one Ministry-MWDSEP',
            'user_id' => 1,
            'pestel_id' => 7,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 2
        PESTELPositiveFactor::Create([
            'name' => 'High sanitation profiling',
            'user_id' => 1,
            'pestel_id' => 7,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 3
        PESTELPositiveFactor::Create([
            'name' => 'Political will',
            'user_id' => 1,
            'pestel_id' => 7,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 4
        PESTELPositiveFactor::Create([
            'name' => 'CPs willing to invest in improving regulatory tools/framework',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 5
        PESTELPositiveFactor::Create([
            'name' => 'Possibility of increased revenue from licensing FSM',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 6
        PESTELPositiveFactor::Create([
            'name' => 'Increased Support and investments of GRZ in WSS sector',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 7
        PESTELPositiveFactor::Create([
            'name' => 'Increased demand for water for economic activities',
            'user_id' => 1,
            'pestel_id' => 8,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 8
        PESTELPositiveFactor::Create([
            'name' => 'Emerging growing centers for piped water schemes instead of individual boreholes/hand pumps',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 9
        PESTELPositiveFactor::Create([
            'name' => 'Increased awareness by communities of causes of water borne diseases such as cholera ',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 10
        PESTELPositiveFactor::Create([
            'name' => 'Pro poor water and sanitation tariff ',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 11
        PESTELPositiveFactor::Create([
            'name' => 'Increased awareness of importance of water for hygiene and good health',
            'user_id' => 1,
            'pestel_id' => 9,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 12
        PESTELPositiveFactor::Create([
            'name' => 'Use of MyWatsan-Quick Fix and toll free line to receive and monitor customer complaints',
            'user_id' => 1,
            'pestel_id' => 10,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 13
        PESTELPositiveFactor::Create([
            'name' => 'Social media platforms to increase visibility',
            'user_id' => 1,
            'pestel_id' => 10,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 14
        PESTELPositiveFactor::Create([
            'name' => 'Web-based NWASCO Information System (NIS) that incorporates onsite sanitation',
            'user_id' => 1,
            'pestel_id' => 10,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 15
        PESTELPositiveFactor::Create([
            'name' => 'Enabling Environment Management Act',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 16
        PESTELPositiveFactor::Create([
            'name' => 'Enabling Public Health Act',
            'user_id' => 1,
            'pestel_id' => 11,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 17
        PESTELPositiveFactor::Create([
            'name' => 'The WSS Act will be changed to capture emerging issues in the sector',
            'user_id' => 1,
            'pestel_id' => 12,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 18
        PESTELPositiveFactor::Create([
            'name' => 'LAs to produce enabling by-laws to augment regulation OSS',
            'user_id' => 1,
            'pestel_id' => 12,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 19
        PESTELPositiveFactor::Create([
            'name' => 'Extension of regulatory mandate to rural areas',
            'user_id' => 1,
            'pestel_id' => 12,
            'organization_id' => 1,
        ]);

        // PESTEL Positive Factor 20
        PESTELPositiveFactor::Create([
            'name' => 'Regulatory framework for rural water supply and sanitation and OSS and FSM',
            'user_id' => 1,
            'pestel_id' => 12,
            'organization_id' => 1,
        ]);
    }
}
