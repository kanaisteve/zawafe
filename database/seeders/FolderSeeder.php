<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Folder;

class FolderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $folders = [
            'General',
            'Personal',
            'Freelance',
            'Work',
        ];

        foreach ($folders as $folder) {
            Folder::Create([
                'name' => $folder,
                'slug' => Str::slug($folder)
            ]);
        }
    }
}
