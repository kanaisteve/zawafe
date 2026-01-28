<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CoreValue;

class CoreValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Integrity',
            'value_proposition' => 'Putting the obligations of NWASCO above one\’s personal interests and conducting oneself in a manner that is beyond reproach',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Innovation',
            'value_proposition' => 'Taking initiative to regulate while ensuring that much is achieved amid limited resources among Licensed WSS Providers',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Transparency',
            'value_proposition' => 'Openness in the course of discharging all our functions while maintaining predictability, fairness and confidentiality',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Accountability',
            'value_proposition' => 'Being responsible to NWASCO and the public for decisions and actions taken and being open to appropriate scrutiny',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Respect',
            'value_proposition' => 'Being considerate to the needs, beliefs, opinions and rights of other staff and the general public',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Gallantry',
            'value_proposition' => 'Being brave, couragous and bold in execution of our duties',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Equality',
            'value_proposition' => 'Promoting social inclusion by treating everyone with fairness',
        ]);

        CoreValue::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'concept' => 'Teamwork and professionalism.',
            'value_proposition' => 'Promote unity of purpose, mutual respect and ethical/professional conduct at all times',
        ]);
    }
}
