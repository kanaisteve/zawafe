<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\StakeholderCategory;

class StakeholderCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Policy Makers',
            'slug' => Str::slug('Policy Makers'),
            'powers' => 'Policy Formulation, Sector Financing',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Service Providers',
            'slug' => Str::slug('Service Providers'),
            'powers' => 'Service Provision',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Consumers',
            'slug' => Str::slug('Consumers'),
            'powers' => 'Feedback on service delivery, Payment for services',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Regulators',
            'slug' => Str::slug('Regulators'),
            'powers' => 'Regulatory enhancement and enforcement, Consumer protection',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Cooperating Partners',
            'slug' => Str::slug('Cooperating Partners'),
            'powers' => 'Financial resources, Technical support, Influence internation policy',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Civil society/ NGOs',
            'slug' => Str::slug('Civil society/ NGOs'),
            'powers' => 'Consumer representation, Comprehensive and timely information',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Regulatory Associations',
            'slug' => Str::slug('Regulatory Associations'),
            'powers' => 'Global regulatory trends and requirements, Benchmarking, Capacity development',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Media',
            'slug' => Str::slug('Media'),
            'powers' => 'Information dissemination',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Learning Institutions and Academia',
            'slug' => Str::slug('Learning Institutions and Academia'),
            'powers' => '',
        ]);

        StakeholderCategory::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Private Sector/Financial Institutions',
            'slug' => Str::slug('Private Sector/Financial Institutions'),
            'powers' => '',
        ]);
    }
}
