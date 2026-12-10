<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0501234567',
            'password' => Hash::make('password'),
        ]);

        $sara = User::factory()->create([
            'name' => 'Sara Ahmed',
            'email' => 'sara@example.com',
            'phone' => '0552345678',
            'password' => Hash::make('password'),
        ]);

        $omar = User::factory()->create([
            'name' => 'Omar Hassan',
            'email' => 'omar@example.com',
            'phone' => '0523456789',
            'password' => Hash::make('password'),
        ]);

        $users = collect([$testUser, $sara, $omar]);

        $tagNames = ['Bug', 'Urgent', 'Design', 'Feature', 'Backend', 'Documentation'];
        $tags = collect($tagNames)->map(fn (string $name) => Tag::factory()->create(['name' => $name]));

        $projectDefinitions = [
            ['user_id' => $testUser->id, 'name' => 'Client Portal Redesign', 'description' => 'Modernize the internal and client-facing portal with responsive Blade templates.'],
            ['user_id' => $testUser->id, 'name' => 'Billing & Invoice Engine', 'description' => 'Automated monthly invoicing, PDF generation, and UAE VAT calculations.'],
            ['user_id' => $sara->id, 'name' => 'Mobile App API v2', 'description' => 'REST endpoints, token authentication, and push notification pipelines.'],
            ['user_id' => $sara->id, 'name' => 'QA & Regression Suite', 'description' => 'Automated feature tests and release checklist across core workflows.'],
            ['user_id' => $omar->id, 'name' => 'Analytics & Reporting Hub', 'description' => 'Executive KPI dashboards, exports, and scheduled weekly reports.'],
        ];

        $projects = collect($projectDefinitions)->map(
            fn (array $attributes) => Project::factory()->create($attributes)
        );

        foreach ($projects as $projectIndex => $project) {
            for ($i = 0; $i < 6; $i++) {
                // Ensure Test User is assigned to some tasks in other users' projects as well
                $assignee = $users[($projectIndex + $i) % $users->count()];

                $task = Task::factory()->create([
                    'project_id' => $project->id,
                    'assigned_to' => $assignee->id,
                ]);

                $randomTagIds = $tags->random(rand(1, 3))->pluck('id')->all();
                $task->tags()->attach($randomTagIds);
            }
        }
    }
}
