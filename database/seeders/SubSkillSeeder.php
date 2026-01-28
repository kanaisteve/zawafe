<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\SubSkill;

class SubSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'HTML',
            'slug' => Str::slug('HTML'),
            'icon' => '2008-2010',
            'excerpt' => 'Basic HTML fundamentals',
            'icon' => 'bx bxl-html5',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'CSS',
            'slug' => Str::slug('CSS'),
            'icon' => 'bx bxl-css3',
            'excerpt' => 'Basic CSS fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'JavaScript',
            'slug' => Str::slug('JavaScript'),
            'icon' => 'bx bxl-javascript',
            'excerpt' => 'Basic JavaScript fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Web Stack',
            'slug' => Str::slug('Frontend Basics'),
            'icon' => 'bx bxl-code-block',
            'excerpt' => 'Basic Web stack fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Boostrap 5',
            'slug' => Str::slug('Bootstrap 5'),
            'icon' => 'bx bxl-bootstrap',
            'excerpt' => 'Basic Bootstrap 5 fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Tailwind CSS',
            'slug' => Str::slug('Tailwind CSS'),
            'icon' => 'bx bxl-tailwind-css',
            'excerpt' => 'Basic JavaScript fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Github',
            'slug' => Str::slug('Github'),
            'icon' => 'bx bxl-github',
            'excerpt' => 'Basic Github fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'PHP',
            'slug' => Str::slug('PHP'),
            'icon' => 'bx bxl-php',
            'excerpt' => 'Basic PHP fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Wordpress',
            'slug' => Str::slug('Wordpress'),
            'icon' => 'bx bxl-wordpress',
            'excerpt' => 'Basic Wordpress fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Laravel',
            'slug' => Str::slug('Laravel'),
            'icon' => 'bx bxl-laravel',
            'excerpt' => 'Basic Laravel fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Symfony',
            'slug' => Str::slug('Symfony'),
            'icon' => 'bx bxl-symfony',
            'excerpt' => 'Basic Symfony fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'MySQL',
            'slug' => Str::slug('MySQL'),
            'icon' => 'data-feather="database"',
            'excerpt' => 'Basic Symfony fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Postgresql',
            'slug' => Str::slug('Postgresql'),
            'icon' => 'dbx bxl-postgresql',
            'excerpt' => 'Basic Postgresql fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'JQuery',
            'slug' => Str::slug('JQuery'),
            'icon' => 'dbx bxl-jquery',
            'excerpt' => 'Basic JQuery fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'NodeJS',
            'slug' => Str::slug('NodeJS'),
            'icon' => 'dbx bxl-nodejs',
            'excerpt' => 'Basic NodeJS fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'VueJS',
            'slug' => Str::slug('VueJS'),
            'icon' => 'dbx bxl-vuejs',
            'excerpt' => 'Basic VueJS fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'ReactJS',
            'slug' => Str::slug('ReactJS'),
            'icon' => 'dbx bxl-vuejs',
            'excerpt' => 'Basic ReactJS fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Linux',
            'slug' => Str::slug('Linux'),
            'icon' => 'dbx bxl-ubuntu',
            'excerpt' => 'Basic Linux fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Python',
            'slug' => Str::slug('Python'),
            'icon' => 'dbx bxl-python',
            'excerpt' => 'Basic Python fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Django',
            'slug' => Str::slug('Django'),
            'icon' => 'dbx bxl-django',
            'excerpt' => 'Basic Django fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Java',
            'slug' => Str::slug('Java'),
            'icon' => 'dbx bxl-java',
            'excerpt' => 'Basic Java fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Spring Framework',
            'slug' => Str::slug('Spring Framework'),
            'icon' => 'dbx bxl-spring',
            'excerpt' => 'Basic Spring Framework fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Kotlin',
            'slug' => Str::slug('Kotlin'),
            'icon' => 'dbx bxl-android',
            'excerpt' => 'Basic Kotlin fundamentals',
            'status' => 'draft',
        ]);

        SubSkill::Create([
            'user_id' => 1,
            'skill_id' => 1,
            'name' => 'Dart',
            'slug' => Str::slug('Dart'),
            'icon' => 'dbx bxl-dart',
            'excerpt' => 'Basic Dart fundamentals',
            'status' => 'draft',
        ]);
    }
}
