<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\DocumentCategory;

class DocumentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $document_categories = [
            'Policies',
            'Guidelines',
            'Instructions',
            'Procedures',
            'Reports',
            'Final Reports',
            'Legal',
            'Contracts',
            'Trainings',
            'Memo',
            'Emails',
            'Meeting Minutes',
            'Photographs',
            'Spreedsheets',
            'Specifications',
            'Technical Documentations',
            'Software Requirements',
        ];

        foreach ($document_categories as $document_category) {
            DocumentCategory::Create([
                'name' => $document_category,
                'slug' => Str::slug($document_category)
            ]);
        }
    }
}
