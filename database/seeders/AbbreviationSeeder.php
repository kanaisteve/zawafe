<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Abbreviation;
use Illuminate\Support\Str;

class AbbreviationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'AfDB',
            'slug' => Str::slug('AfDB'),
            'meaning' => 'Africa Development Bank',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'AFUR',
            'slug' => Str::slug('AFUR'),
            'meaning' => 'African Forum for Utility Regulators',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'AGM',
            'slug' => Str::slug('AGM'),
            'meaning' => 'Annual General Meeting',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'BMGF',
            'slug' => Str::slug('BMGF'),
            'meaning' => 'Bill & Melinda Gates Foundation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'CBU',
            'slug' => Str::slug('CBU'),
            'meaning' => 'Copperbelt University',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'CCPC',
            'slug' => Str::slug('CCPC'),
            'meaning' => 'Consumer Competition and Protection Commission',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'CP’s',
            'slug' => Str::slug('CP’s'),
            'meaning' => 'Cooperating Partners',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'CUs',
            'slug' => Str::slug('CUs'),
            'meaning' => 'Commercial Utilities',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'DCL',
            'slug' => Str::slug('DCL'),
            'meaning' => 'Dynamic Concepts Ltd',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'ERB',
            'slug' => Str::slug('ERB'),
            'meaning' => 'Energy Regulation Board',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'ESAWAS',
            'slug' => Str::slug('ESAWAS'),
            'meaning' => 'Eastern and Southern Africa Water and Sanitation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'doc_type' => '2021-2025',
            'initial' => 'FSM',
            'slug' => Str::slug('FSM'),
            'meaning' => 'Energy Regulation Board',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'GIZ',
            'slug' => Str::slug('GIZ'),
            'meaning' => 'German International Agency',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'GRZ',
            'slug' => Str::slug('GRZ'),
            'meaning' => 'Government of Republic of Zambia',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'ICT',
            'slug' => Str::slug('ICT'),
            'meaning' => 'Information, Communication Technology',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'JICA',
            'slug' => Str::slug('JICA'),
            'meaning' => 'Japan International Cooperation Agency',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'KPIs',
            'slug' => Str::slug('KPIs'),
            'meaning' => 'Key Performance Indicators',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'LA',
            'slug' => Str::slug('LA'),
            'meaning' => 'Local Authority',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'LA',
            'slug' => Str::slug('LA'),
            'meaning' => 'Local Authority',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'M&E',
            'slug' => Str::slug('M&E'),
            'meaning' => 'Monitoring and Evaluation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MIS',
            'slug' => Str::slug('MIS'),
            'meaning' => 'Management Information System',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MLG',
            'slug' => Str::slug('MLG'),
            'meaning' => 'Ministry of Local Government',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MOF',
            'slug' => Str::slug('MOF'),
            'meaning' => 'Ministry of Finance',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MOH',
            'slug' => Str::slug('MOH'),
            'meaning' => 'Ministry of Health',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MOL',
            'slug' => Str::slug('MOL'),
            'meaning' => 'Ministry of Lands',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MoUs',
            'slug' => Str::slug('MoUs'),
            'meaning' => 'Memorandum of Understanding',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'MWDSEP',
            'slug' => Str::slug('MWDSEP'),
            'meaning' => 'Ministry of Water Development, Sanitation and Environmental Protection',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'N/A',
            'slug' => Str::slug('N/A'),
            'meaning' => 'Not Applicable',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'NDP',
            'slug' => Str::slug('NDP'),
            'meaning' => 'National Development Plan',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'NRDC',
            'slug' => Str::slug('NRDC'),
            'meaning' => 'Natural Resource Development College',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'NWASCO',
            'slug' => Str::slug('NWASCO'),
            'meaning' => 'National Water Supply and Sanitation Council',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'ODF',
            'slug' => Str::slug('ODF'),
            'meaning' => 'Open Defecation Free',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'OSS',
            'slug' => Str::slug('OSS'),
            'meaning' => 'On-Site Sanitation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'PESTEL',
            'slug' => Str::slug('PESTEL'),
            'meaning' => 'Political, Economic, Social, Technological, Environmental and Legal',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'R&D',
            'slug' => Str::slug('R&D'),
            'meaning' => 'Research and Development',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'RWSS',
            'slug' => Str::slug('RWSS'),
            'meaning' => 'Rural Water Supply Sanitation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SDG',
            'slug' => Str::slug('SDG'),
            'meaning' => 'Sustainable Development Goal',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SLA',
            'slug' => Str::slug('SLA'),
            'meaning' => 'Service Level Agreement',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SLG',
            'slug' => Str::slug('SLG'),
            'meaning' => 'Service Level Guarantee',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SNV',
            'slug' => Str::slug('SNV'),
            'meaning' => 'Netherlands Development Organisation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SOs',
            'slug' => Str::slug('SOs'),
            'meaning' => 'Strategic Objectives',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SP',
            'slug' => Str::slug('SP'),
            'meaning' => 'Strategic Plan',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'SWOT',
            'slug' => Str::slug('SWOT'),
            'meaning' => 'Strengths, Weaknesses, Opportunities and Threats',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'UNICEF',
            'slug' => Str::slug('UNICEF'),
            'meaning' => 'The United Nations Children’s Fund',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'UNZA',
            'slug' => Str::slug('UNZA'),
            'meaning' => 'University of Zambia',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'WARMA',
            'slug' => Str::slug('WARMA'),
            'meaning' => 'Water Resources Management Authority',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'WSS',
            'slug' => Str::slug('WSS'),
            'meaning' => 'Water Supply and Sanitation',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'WQ',
            'slug' => Str::slug('WQ'),
            'meaning' => 'Water Quality',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'ZABS',
            'slug' => Str::slug('ZABS'),
            'meaning' => 'Zambia Bureau of Standards',
        ]);

        Abbreviation::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'doc_type' => 'Strategic Plan',
            'period' => '2021-2025',
            'initial' => 'ZEMA',
            'slug' => Str::slug('ZEMA'),
            'meaning' => 'Zambia Environmental Management Agency',
        ]);
    }
}
