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

        // Remove the earlier placeholder samples.
        Project::whereIn('title', ['Portfolio Website', 'Sample Database Project'])->delete();

        // Newest id shows first, so the list is in reverse order.
               $projects = [
            [
                'title' => 'UI/UX Enhancement',
                'category' => 'UI/UX Design',
                'description' => 'A redesign that improves the layout and usability of an existing interface, designed in Figma.',
                'project_url' => 'https://www.figma.com/proto/Rt6V7E1jZ5k4BifPF6Yovt/IT101?node-id=598-1845&t=1hU26ARcu8F6iZJQ-1&scaling=min-zoom&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=36%3A13&show-proto-sidebar=1',
                'image' => '/images/projects/uiux-enhancement.png',
            ],
            [
                'title' => 'Library Information System',
                'category' => 'UI/UX Design',
                'description' => 'Interface design for a library information system, prototyped in Figma.',
                'project_url' => 'https://www.figma.com/proto/Ryka9GqNFvAnNrcf6swbiE/library-prototype?node-id=2-2&t=oKULx5BSN0O7nKVE-1&scaling=min-zoom&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=2%3A2',
                'image' => '/images/projects/library-system.png',
            ],
            [
                'title' => 'Health Information System',
                'category' => 'System Development',
                'description' => 'A health information system developed as a class project to organize and manage health-related records.',
                'project_url' => null,
                'image' => '/images/projects/health-system.png',
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }
    }
}
