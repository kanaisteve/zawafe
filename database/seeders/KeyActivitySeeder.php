<?php

namespace Database\Seeders;

use App\Models\KeyActivity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KeyActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // =============================== 2009-2012 

        // 1.1. Key Activity 1
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 1,
            'duration' => '2007',
            'budget_1' => '6,500,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Strengthen incentives in tariffs',
        ]);

        // 1.2. Key Activity 2
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 2,
            'duration' => '2007',
            'budget_1' => '10,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => '2 days Retreat',
        ]);

        // 1.3. Key Activity 3
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 5,
            'duration' => '2007',
            'budget_1' => '38,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Consultation meetings',
        ]);

        // 1.4. Key Activity 4
        KeyActivity::Create([
            'user_id' => 1,
            'priority_action_id' => 6,
            'duration' => '2007',
            'budget_1' => '2,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Communication',
        ]);

        // 1.5. Key Activity 5
        KeyActivity::Create([
            'user_id' => 1,
            'priority_action_id' => 7,
            'duration' => '2007',
            'budget_1' => '34,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Study(outsource), training,reward',
        ]);

        // 1.6. Key Activity 6
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 9,
            'duration' => '2007',
            'budget_1' => '8,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Retreats,consultations,print & publish',
        ]);

        // 1.7. Key Activity 7
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 8,
            'duration' => '2007',
            'budget_1' => '78,200,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Increase the number of part-time inspectors up to 20',
        ]);

        // 1.8. Key Activity 8
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 2,
            'duration' => '2007',
            'budget_1' => '38,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'consultations, dissemination',
        ]);

        // 1.9. Key Activity 9
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 10,
            'duration' => '2007',
            'budget_1' => '60,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => '1 day workshop',
        ]);

        // 1.10. Key Activity 10
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 16,
            'duration' => '2007',
            'budget_1' => '2,500,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Elaborate filing system and train staff',
        ]);

        // 1.11. Key Activity 11
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 17,
            'duration' => '2007',
            'budget_1' => '35,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Publish and disseminate sector reports',
        ]);

        // 1.11. Key Activity 12
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 18,
            'duration' => '2007',
            'budget_1' => '12,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Meetings with stakeholders',
        ]);

        // 1.11. Key Activity 13
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 19,
            'duration' => '2007',
            'budget_1' => '5,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Enhance staff knowledge &capacity, participate in meetings and advise',
        ]);

        // 1.14. Key Activity 14
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 20,
            'duration' => '2007',
            'budget_1' => '3,500,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Follow up devpts,liase, network and participate',
        ]);

        // 1.15. Key Activity 15
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 21,
            'duration' => '2007',
            'budget_1' => '4,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Liase with MOF,SAG & WWD, input,advise, proposals, timely feedback on implement',
        ]);

        // 1.16. Key Activity 16
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 22,
            'duration' => '2007',
            'budget_1' => '12,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Consult stakeolders-workshops,advise,contribute on SWAp',
        ]);

        // 1.17. Key Activity 17
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 23,
            'duration' => '2007',
            'budget_1' => '41,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Extension of 4 WWGs & institutionalise CU consultation with customers on tariffs; Adverts,interviews,venue,travel expenses& refreshments',
        ]);

        // 1.18. Key Activity 18
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 24,
            'duration' => '2007',
            'budget_1' => '28,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Wider coverage of WSS issues in quarterly bulleting, print 4 in a year',
        ]);

        // 1.19. Key Activity 19
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 24,
            'duration' => '2007',
            'budget_1' => '10,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Other reports/ publications',
        ]);

        // 1.20. Key Activity 20
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 24,
            'duration' => '2007',
            'budget_1' => '15,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Media forum, press briefing and networking',
        ]);

        // 1.21. Key Activity 21
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 24,
            'duration' => '2007',
            'budget_1' => '24,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Increase programming of Radio and TV',
        ]);

        // 1.21. Key Activity 22
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 24,
            'duration' => '2007',
            'budget_1' => '40,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Hold 4 CEO/PR forums',
        ]);

        // 1.22. Key Activity 23
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 25,
            'duration' => '2007',
            'budget_1' => '16,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Preparations',
        ]);

        // 1.22. Key Activity 24
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'priority_action_id' => 26,
            'duration' => '2007',
            'budget_1' => '8,000,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'title' => 'Increase feedback on sector report coverage',
        ]);

        // Strategic Objectives 2021-2025

        // 5.1. Key Activity 25
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 1,
            'source' => '2016-2020 SP',
            'title' => 'Implement developed guidelines for monitoring RWSS service delivery (i.e Water quality monitoring, pricing mechanism and SLG)',
            'measure_of_verification' => 'Water Quality Reports, Approved Tariffs, Signed agreement with service provider',
            'key_performance_indicators' => 'Guidelines implemented in 5 CUs',
            'assumption' => 'Financial resources',
            'driver' => 'Chief Inspector',
            'budget_1' => '953,600',
            'budget_2' => '953,600',
            'budget_3' => '953,600',
            'budget_4' => '953,600',
            'budget_5' => '953,600',
            'total_budget' => '4,768,000',
        ]);

        // 5.2. Key Activity 26
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 2,
            'source' => '2016-2020 SP',
            'title' => 'Facilitate implementation of City Wide Inclusive Sanitation (CWIS)',
            'measure_of_verification' => 'Reports',
            'key_performance_indicators' => 'CWIS implemented in 5 cities',
            'assumption' => 'Financial resources',
            'driver' => 'Technical Inspector - Sanitation',
            'budget_1' => '376,000 3',
            'budget_2' => '376,000 3',
            'budget_3' => '376,000 3',
            'budget_4' => '376,000 3',
            'budget_5' => '376,000 3',
            'total_budget' => '1,880,000',
        ]);

        // 5.3. Key Activity 27
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 3,
            'source' => 'SWOT',
            'title' => 'Create Joint Implementation Teams (JITs)',
            'measure_of_verification' => 'Minutes of JITs',
            'key_performance_indicators' => '4 JITs created and operational',
            'assumption' => '',
            'driver' => 'Chief Inspector',
            'budget_1' => '100,000',
            'budget_2' => '100,000',
            'budget_3' => '100,000',
            'budget_4' => '100,000',
            'budget_5' => '100,000',
            'total_budget' => '500,000',
        ]);

        // 5.4. Key Activity 28
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 3,
            'source' => 'SWOT',
            'title' => 'Enhance internal logistic to accomodate expanded mandate',
            'measure_of_verification' => 'Asset register',
            'key_performance_indicators' => 'Procure atleast 1 motor vehicles annually',
            'assumption' => 'Availability of financial resurces',
            'driver' => 'Finance and administration manager',
            'budget_1' => '700,000',
            'budget_2' => '700,000',
            'budget_3' => '700,000',
            'budget_4' => '700,000',
            'budget_5' => '700,000',
            'total_budget' => '3,500,000',
        ]);

        // 5.5. Key Activity 29
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 3,
            'source' => 'SWOT',
            'title' => '',
            'measure_of_verification' => 'Asset register',
            'key_performance_indicators' => 'Procure IT equipment and systems',
            'assumption' => 'Availability of financial resurces',
            'driver' => 'Finance and administration manager',
            'budget_1' => '170,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '170,000',
        ]);

        // 5.6. Key Activity 30
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 4,
            'source' => 'SWOT',
            'title' => 'Review of the NWASCO organisational structure',
            'measure_of_verification' => 'Report',
            'key_performance_indicators' => 'Approved organisational structure in place',
            'assumption' => 'Willingness to change by current NWASCO team',
            'driver' => 'Legal Counsel',
            'budget_1' => '',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '100,000',
        ]);

        // 5.6. Key Activity 31
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 4,
            'source' => 'SWOT',
            'title' => 'Increase number of inspectors',
            'measure_of_verification' => '',
            'key_performance_indicators' => '2 Full time inspectors engaged',
            'assumption' => 'Availability of financial resurces',
            'driver' => '',
            'budget_1' => '',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '500,000',
        ]);

        // 5.6. Key Activity 32
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 4,
            'source' => '',
            'title' => '',
            'measure_of_verification' => 'Recruitment reports',
            'key_performance_indicators' => '65 PTIs recruited',
            'assumption' => 'Financial resurces',
            'driver' => 'Legal Counsel/Chief Inspector',
            'total_budget' => '300,000',
        ]);

        // 5.6. Key Activity 33
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 4,
            'source' => 'SWOT',
            'title' => 'Training of staff on RWSS and OSS regulation',
            'measure_of_verification' => 'Training reports',
            'key_performance_indicators' => '8 staff trained',
            'assumption' => 'Training needs assessment effectively done',
            'driver' => 'Finance and administration Manager',
            'driver' => '',
            'budget_1' => '60,000',
            'budget_2' => '60,000',
            'budget_3' => '60,000',
            'budget_4' => '60,000',
            'budget_5' => '60,000',
            'total_budget' => '300,000',
        ]);

        // 5.6. Key Activity 34
        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 5,
            'source' => 'SWOT Matrix',
            'title' => 'Ensure increased access to WSS services',
            'measure_of_verification' => 'Sector Report',
            'key_performance_indicators' => '95% access to water supply in urban areas, 85% access to water in Rural areas, 80% access to sanitation supply in urban areas, 70% access to Sanitation in Rural areas',
            'assumption' => 'Availability of financial resurces',
            'driver' => 'Chief Inspector',
            'budget_1' => '485,000',
            'budget_2' => '485,000',
            'budget_3' => '485,000',
            'budget_4' => '485,000',
            'budget_5' => '485,000',
            'total_budget' => '2,425,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 5,
            'source' => 'SWOT Matrix',
            'title' => 'Establish a Benchmarking System for RWSS, OSS and FSM',
            'measure_of_verification' => 'Sector Report',
            'key_performance_indicators' => 'Develop and monitor KPI for RWSS, OSS and FSM',
            'assumption' => 'Availability of financial resurces',
            'driver' => 'Senior Inspector Technical',
            'budget_1' => '100,000',
            'budget_2' => '200,000',
            'budget_3' => '200,000',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '500,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 6,
            'source' => '2016-2020 SP',
            'title' => 'Ensure CUs comply with water quality monitoring guidelines',
            'measure_of_verification' => 'Sector Report and Routine Inspection Reports',
            'key_performance_indicators' => 'All CUs comply with water quality monitoring guideline (ISO 17025 and meeting benchmark of 95%)',
            'assumption' => 'Availability of financial resurces',
            'driver' => 'Technical Inspector Water',
            'budget_1' => '5,000',
            'budget_2' => '5,000',
            'budget_3' => '5,000',
            'budget_4' => '5,000',
            'budget_5' => '5,000',
            'total_budget' => '25,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 6,
            'source' => '2016-2020 SP',
            'title' => 'Ensure reduction of reduction of NRW',
            'measure_of_verification' => 'Sector Report',
            'key_performance_indicators' => 'Reduce NRW by 10%',
            'assumption' => 'Support and coordination with MWDSEP',
            'driver' => 'Chief Inspector',
            'budget_1' => '100,000',
            'budget_2' => '100,000',
            'budget_3' => '100,000',
            'budget_4' => '100,000',
            'budget_5' => '100,000',
            'total_budget' => '500,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 6,
            'source' => '2016-2020 SP',
            'title' => 'Ensure Energy Efficiency in CUs',
            'measure_of_verification' => 'Inspection Reports',
            'key_performance_indicators' => 'All CUs implement energy efficiency guidelines',
            'assumption' => '',
            'driver' => 'Technical Inspector Water',
            'budget_1' => '60,000',
            'budget_2' => '60,000',
            'budget_3' => '60,000',
            'budget_4' => '60,000',
            'budget_5' => '',
            'total_budget' => '300,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 6,
            'source' => '2016-2020 SP',
            'title' => 'Facilitate for Climate resilient CUs',
            'measure_of_verification' => 'Inspection Report',
            'key_performance_indicators' => 'All CUs use the climate change screen tool',
            'assumption' => '',
            'driver' => 'Senior Inspector Technical',
            'budget_1' => '25,000',
            'budget_2' => '25,000',
            'budget_3' => '25,000',
            'budget_4' => '25,000',
            'budget_5' => '',
            'total_budget' => '100,000',
        ]);


        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 6,
            'source' => 'PESTEL',
            'title' => 'Support CUs to develop and implement strategies to respond to Pandemics and emergencies',
            'measure_of_verification' => 'Reports',
            'key_performance_indicators' => 'All CUs develop and implement Mitigation and emergency plans',
            'assumption' => '',
            'driver' => 'Senior Inspector Technical',
            'budget_1' => '',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '100,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 6,
            'source' => '2016-2020 SP',
            'title' => 'Fully operationalise MyWatSan Quick fix online compliants platform',
            'measure_of_verification' => 'Customer Compliants Report',
            'key_performance_indicators' => 'All CUs fully utilising the WatSan Qickfix Compliants platform',
            'assumption' => '100% system uptime',
            'driver' => 'Systems and Customer Services Assistant',
            'budget_1' => '80,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '80,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 7,
            'source' => 'Stakeholder feedback',
            'title' => 'Monitor and report WSS service provision to marginalised groups',
            'key_performance_indicators' => 'Modify the NWSACO Inforamtion System (NIS) to produce reports on WSS coverage to Peri urban and low income areas',
            'measure_of_verification' => 'NIS',
            'assumption' => 'Availability of resources',
            'driver' => 'Technical Inspector Water',
            'budget_1' => '30,000',
            'budget_2' => '30,000',
            'budget_3' => '30,000',
            'budget_4' => '30,000',
            'budget_5' => '30,000',
            'total_budget' => '150,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 8,
            'source' => 'SWOT, PESTEL',
            'title' => 'Implement regulation of gated/own use suppliers of WSS services',
            'key_performance_indicators' => 'Grow revenues by 2.5% per annum',
            'measure_of_verification' => 'Financial Reports',
            'assumption' => 'Enacting of the new WSS Act',
            'driver' => 'Chief Inspector',
            'budget_1' => '70,000',
            'budget_2' => '70,000',
            'budget_3' => '70,000',
            'budget_4' => '70,000',
            'budget_5' => '70,000',
            'total_budget' => '350,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 8,
            'source' => 'SWOT, PESTEL',
            'title' => 'Prepare annual funding proposals to (CPs, Development Banks etc.) to support the implementation of the Strategic Plan',
            'key_performance_indicators' => 'Grow revenues by 2.5% per annum',
            'measure_of_verification' => 'Funding Proposal',
            'assumption' => 'Stable Macro economic and Political Environment',
            'driver' => 'Senior Inspector financial and commercial management',
            'budget_1' => '5,000',
            'budget_2' => '5,000',
            'budget_3' => '5,000',
            'budget_4' => '5,000',
            'budget_5' => '5,000',
            'total_budget' => '25,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 9,
            'source' => 'SWOT, PESTEL',
            'title' => 'Determine cost reflective and socially inclusive tariffs',
            'key_performance_indicators' => '7 CUs attain 100% full cost coverage',
            'measure_of_verification' => 'Board Approval Minutes',
            'assumption' => 'Tariffs implemented as approved',
            'driver' => 'Senior Inspector financial and commercial management',
            'budget_1' => '54,800',
            'budget_2' => '54,800',
            'budget_3' => '54,800',
            'budget_4' => '54,800',
            'budget_5' => '54,800',
            'total_budget' => '274,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 10,
            'source' => 'SWOT',
            'title' => 'Facilitate for strengthening the law governing appointment of the Board',
            'key_performance_indicators' => 'Clear direction on the appointment of Boards incorporated in the WSS Services bill',
            'measure_of_verification' => 'WSS services bill',
            'assumption' => 'Approval of WSS amendments by Cabinet',
            'driver' => 'Secretary to Council',
            'budget_1' => '50,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '50,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 10,
            'source' => 'SWOT',
            'title' => 'Implement performance monitoring system for CU Board',
            'key_performance_indicators' => 'Include CU board performance in the annual sector report',
            'measure_of_verification' => 'Sector Report',
            'assumption' => '',
            'driver' => 'Chief Inspector',
            'budget_1' => '70,000',
            'budget_2' => '70,000',
            'budget_3' => '70,000',
            'budget_4' => '70,000',
            'budget_5' => '70,000',
            'total_budget' => '350,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 10,
            'source' => 'SWOT',
            'title' => 'Revise the WSS Act No.28 of 1997',
            'key_performance_indicators' => 'WSS Act repealed and replaced',
            'measure_of_verification' => 'WSS Act',
            'assumption' => 'GRZ Support through the process of drafting the Bill',
            'driver' => 'Secretary to Council',
            'budget_1' => '50,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '50,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 11,
            'source' => 'SWOT',
            'title' => 'Implement Board performance assessment mechanism',
            'key_performance_indicators' => 'Annual performance Monitoring of all Board Chair persons (based on Performance contract between Board and MWDSEP) undertaken',
            'measure_of_verification' => 'Inspection Reports and Sector Reports',
            'assumption' => 'Contracts between the Minister MWDSEP and the board chairpersons signed',
            'driver' => 'Director',
            'budget_1' => '27,720',
            'budget_2' => '27,720',
            'budget_3' => '27,720',
            'budget_4' => '27,720',
            'budget_5' => '27,720',
            'total_budget' => '138,600',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 12,
            'source' => 'SWOT',
            'title' => 'Implement Corporate Governance Guidelines',
            'key_performance_indicators' => 'All CUs comply with the Corporate Governance',
            'measure_of_verification' => 'Inspection Reports',
            'assumption' => 'Support from MWDSEP',
            'driver' => 'Director',
            'budget_1' => '10,000',
            'budget_2' => '10,000',
            'budget_3' => '10,000',
            'budget_4' => '10,000',
            'budget_5' => '10,000',
            'total_budget' => '50,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 12,
            'source' => 'SWOT',
            'title' => 'Undertake periodic Corporate Governance training of CU Boards',
            'key_performance_indicators' => 'Annual corporate governance training undertaken',
            'measure_of_verification' => 'Training Reports',
            'assumption' => 'Support from MWDSEP',
            'driver' => 'Director',
            'budget_1' => '60,000',
            'budget_2' => '60,000',
            'budget_3' => '60,000',
            'budget_4' => '60,000',
            'budget_5' => '60,000',
            'total_budget' => '300,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 13,
            'source' => '2016-2020 SP',
            'title' => 'Create a GIS database for WSS facilities',
            'key_performance_indicators' => 'Coordinate GIS mapping for WSS facilities for 4 CUs',
            'measure_of_verification' => 'GIS database',
            'assumption' => 'Availability of funds',
            'driver' => 'Technical Inspector Sanitation',
            'budget_1' => '300,000',
            'budget_2' => '300,000',
            'budget_3' => '300,000',
            'budget_4' => '300,000',
            'budget_5' => '300,000',
            'total_budget' => '1,500,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 13,
            'source' => '2016-2020 SP',
            'title' => 'Maintain MyWatSan Quick Fix Complaints Platform',
            'key_performance_indicators' => '99% functionality of MyWatSan Quick Fix Complaints platform at all times',
            'measure_of_verification' => 'PR Reports',
            'assumption' => '',
            'driver' => 'Systems and Customer Service Assistant',
            'budget_1' => '60,000',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '60,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 14,
            'source' => '2016-2020 SP',
            'title' => 'Promote use of MyWatSan Quick Fix mobile App and Toll free line 5252 by the general public',
            'key_performance_indicators' => '95% of annual activities in the Communication strategy implemented',
            'measure_of_verification' => 'PR Reports',
            'assumption' => 'Svailability of funds',
            'driver' => 'Public Relations and Communications Manager',
            'budget_1' => '155,600',
            'budget_2' => '155,600',
            'budget_3' => '155,600',
            'budget_4' => '155,600',
            'budget_5' => '155,600',
            'total_budget' => '778,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 15,
            'source' => 'SWOT Matrix',
            'title' => 'Establish a Research fund to facilitate undertaking of research',
            'key_performance_indicators' => 'At least 1 research undertaken annually',
            'measure_of_verification' => 'Report',
            'assumption' => '',
            'driver' => 'Resource Centre and Infomation Officer',
            'budget_1' => '292,000',
            'budget_2' => '292,000',
            'budget_3' => '292,000',
            'budget_4' => '292,000',
            'budget_5' => '292,000',
            'total_budget' => '1,460,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 15,
            'source' => 'SWOT Matrix',
            'title' => 'Establish mechanism for benchmarking and sharing research findings',
            'key_performance_indicators' => 'Undertake annual benchmarking/sharing event',
            'measure_of_verification' => 'Report',
            'assumption' => '',
            'driver' => 'Resource Centre and Infomation Officer',
            'budget_1' => '40,000',
            'budget_2' => '40,000',
            'budget_3' => '40,000',
            'budget_4' => '40,000',
            'budget_5' => '40,000',
            'total_budget' => '200,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 16,
            'source' => 'SWOT Matrix',
            'title' => 'Establish skills and innovation platform for the sector',
            'key_performance_indicators' => 'Annual skill and innovation challenge event held',
            'measure_of_verification' => 'Reports and publications',
            'assumption' => 'Availability of funds',
            'driver' => 'Senior Inspector commercial and financial management',
            'budget_1' => '70,000',
            'budget_2' => '70,000',
            'budget_3' => '70,000',
            'budget_4' => '70,000',
            'budget_5' => '70,000',
            'total_budget' => '350,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 17,
            'source' => 'Policy Review',
            'title' => 'Build Capacity in Regulatory Impact Assessment (RIA)',
            'key_performance_indicators' => '3 people trained in RIA',
            'measure_of_verification' => 'Training Report',
            'assumption' => '',
            'driver' => 'Finance and Administration Manager',
            'budget_1' => '120,000',
            'budget_2' => '120,000',
            'budget_3' => '600,000',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '300,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 17,
            'source' => 'Policy Review',
            'title' => 'Undertake periodic RIA',
            'key_performance_indicators' => '3 RIAs conducted',
            'measure_of_verification' => 'RIA Reports',
            'assumption' => '',
            'driver' => 'Secretatry to Council',
            'budget_1' => '',
            'budget_2' => '250,000',
            'budget_3' => '',
            'budget_4' => '250,000',
            'budget_5' => '',
            'total_budget' => '500,000',
        ]);

        KeyActivity::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'key_output_id' => 17,
            'source' => 'SWOT Matrix',
            'title' => 'Provide advice on policy formulation and implementation',
            'key_performance_indicators' => 'Annual Policy briefs prepared and sent to MWDSEP',
            'measure_of_verification' => 'Policy brief',
            'assumption' => '',
            'driver' => 'Director',
            'budget_1' => '',
            'budget_2' => '',
            'budget_3' => '',
            'budget_4' => '',
            'budget_5' => '',
            'total_budget' => '0',
        ]);
    }
}
