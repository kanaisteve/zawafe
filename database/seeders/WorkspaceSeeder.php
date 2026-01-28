<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Workspace;

class WorkspaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspaces = [
            'Work',
            'Personal',
            'Home',
        ];

        foreach ($workspaces as $workspace) {
            Workspace::Create([
                'name' => $workspace,
                'slug' => Str::slug($workspace),
                'user_id' => 1,
                'company_id' => 1,
            ]);
        }
    }
}
