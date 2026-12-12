<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('PORTFOLIO_OWNER_EMAIL', 'owner@example.com')],
            [
                'name' => env('PORTFOLIO_OWNER_NAME', 'Portfolio Owner'),
                'password' => Hash::make(env('PORTFOLIO_OWNER_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ],
        );

        if (Project::count() === 0) {
            Project::insert([
                [
                    'title' => 'Portfolio Website',
                    'description' => 'A personal website built with HTML and CSS that introduces me and showcases my skills.',
                    'category' => 'Web Development',
                    'project_url' => 'https://github.com/caithlynannemoran-design/portfolio-project',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Sample Database Project',
                    'description' => 'Replace this with a real database or system analysis project from class.',
                    'category' => 'Database',
                    'project_url' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
