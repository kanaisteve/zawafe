<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KeyTerm;
use Illuminate\Support\Str;

class KeyTermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Baseline',
            'slug' => Str::slug('Baseline'),
            'meaning' => 'The existing metrics or situation of the quantitative or qualitative indicator in the planned activities that will be used as the basis for tracking and measuring progress.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Key Result Area',
            'slug' => Str::slug('Key Result Area'),
            'meaning' => 'Grouping or a number related activities or areas from which the main result is expected.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Institutional Governance',
            'slug' => Str::slug('Institutional Governance'),
            'meaning' => 'The style of organisational order which NWASCO will use during the implementation of the Strategic Plan in order to ensure unity of purpose towards achievement of the planned activities.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Mission',
            'slug' => Str::slug('Mission'),
            'meaning' => 'The fundamental purpose of NWASCO that describes the reason for its existence, what it does and how it does its business to achieve its vision.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Performance Indicator',
            'slug' => Str::slug('Performance Indicator'),
            'meaning' => 'A pointer that will be used to measure the attainment /achievement of strategic directions and objectives.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Outcome',
            'slug' => Str::slug('Outcome'),
            'meaning' => 'A tangible result, product or service from the implementation of the stra-tegic objectives.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Pre-conditions',
            'slug' => Str::slug('Pre-conditions'),
            'meaning' => 'Conditions which are internal in nature that will need to be put in place for effective implementation of NWASCO’s Strategic Plan.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Driver/Responsible Officer',
            'slug' => Str::slug('Driver/Responsible Officer'),
            'meaning' => 'An individual within NWASCO leadership or management system who will be assigned and be held accountable for carrying out a prescribed objective or any of its activities for attainment of desired results.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Strategic Assumptions/Risks/Critical Factors',
            'slug' => Str::slug('Strategic Assumptions/Risks/Critical Factors'),
            'meaning' => 'Extenuating factors outside the control of NWASCO that need to be present for NWASCO to be able to effectively implement the Strategic Plan.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'doc_type' => '2021-2025',
            'term' => 'Strategic Direction',
            'slug' => Str::slug('Strategic Direction'),
            'meaning' => 'Area of focus which defines the direction NWASCO will take in order to realize the mission and vision as described for the period 2021-2025.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Strategic Plan',
            'slug' => Str::slug('Strategic Plan'),
            'meaning' => 'The compilation of situational analysis outcomes; all the strategic objec-tives and their respective desired outcomes, key activities, performance indicators, means of verification and respective timelines; and budget-ary information for organizational implementation',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Key Activities',
            'slug' => Str::slug('Key Activities'),
            'meaning' => 'Broad and detailed actions that will be undertaken in order to realize the strategic objectives.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Key Performance Indicator or Target',
            'slug' => Str::slug('Key Performance Indicator or Target'),
            'meaning' => 'A defined measure of performance towards which individual or group effort will be directed during the implementation of the Strategic Plan.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Theme',
            'slug' => Str::slug('Theme'),
            'meaning' => 'The approach/thrust/area of emphasis that will guide the operations and programmes of NWASCO during the Strategic Plan period.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Republic',
            'slug' => Str::slug('Republic'),
            'meaning' => 'Government of the Republic of Zambia.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Values',
            'slug' => Str::slug('Values'),
            'meaning' => 'Used synonymously with NWASCO culture and governing beliefs through which NWASCO will behave, make decisions, and relate with its clients and society at large during the implementation of the Strategic Plan.',
        ]);

        KeyTerm::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'term' => 'Vision',
            'slug' => Str::slug('Vision'),
            'meaning' => 'A long-term projection of desired contribution that NWASCO would like to make in the Water Supply and Sanitation sector in Zambia and be-yond.',
        ]);
    }
}
