<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PolicyType;
use Illuminate\Support\Str;

class PolicyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * source_1: https://extranet.who.int/nutrition/gina/en/policies/1582/type_of_policy
         * source_2: https://extranet.who.int/nutrition/gina/en/policies/1582  
         * source_3: http://www.zambianembassy.it/the-country/major-government-policies/        
         */

        $policy_types = [
            // Legistration relevant to nutrition
            'Customs and Excise (Amendment), 2018',
            'Food and Drugs (Marketing of Breast Milk Substitutes) Regulations, 2006 (Statutory Instrument No. 48 of 2006)',
            'Mandatory Food Fortification Standards for Salt',
            'Mandatory Fortification of Household Sugar with Vitamin A',
            'Food Reserve Agency Act',
            'Zambia Bureau of Standards Act',
            'Maternity Protection Law – CAP 268 of the Laws of Zambia,',
            'Food and Drugs Act',
            'National Food and Nutrition Commission Act',
            'Employment Act',
            // Health Sector Policy, Strategy or Plan with Nutrition Components
            'Public Health Act',
            'Roadmap for Accelerating Reduction of Maternal, Newborn and Child Mortality, 2013-2016',
            'National AIDS Strategic Framework',
            'National Health Strategic Plan',
            // Comprehensive nation nutrition policy, strategy or plan
            'National Food and Nutrition Strategic Plan for Zambia 2011-2016',
            'National Food & Nutrition Policy',
            'National Food and Nutrition Implementation Plan',
            // Food Security or Agriculture sector national policy, strategy or plan with nutrition components
            'National Agricultural Policy (NAP)',
        ];

        foreach ($policy_types as $policy_type) {
            PolicyType::Create([
                'user_id' => 1,
                'name' => $policy_type,
                'slug' => Str::slug($policy_type)
            ]);
        }
    }
}
