<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_eloquent_relationships_work_correctly(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $owner->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);
        $tag = Tag::factory()->create(['name' => 'Urgent']);
        $task->tags()->attach($tag->id);

        $this->assertTrue($owner->projects->contains($project));
        $this->assertTrue($project->owner->is($owner));
        $this->assertTrue($project->tasks->contains($task));
        $this->assertTrue($task->project->is($project));
        $this->assertTrue($task->assignee->is($assignee));
        $this->assertTrue($assignee->assignedTasks->contains($task));
        $this->assertTrue($task->tags->contains($tag));
        $this->assertTrue($tag->tasks->contains($task));
        $this->assertTrue($owner->tasks->contains($task)); // hasManyThrough
    }

    public function test_deleting_project_deletes_its_tasks(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create(['project_id' => $project->id]);

        $project->delete();

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_deleting_user_sets_assigned_to_null_on_tasks(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $owner->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);

        $assignee->delete();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'assigned_to' => null,
        ]);
    }

    public function test_tasks_use_soft_deletes(): void
    {
        $task = Task::factory()->create();
        $task->delete();

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_database_seeder_populates_expected_counts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('projects', 5);
        $this->assertDatabaseCount('tasks', 30);
        $this->assertDatabaseCount('tags', 6);
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
        $this->assertGreaterThanOrEqual(30, \DB::table('tag_task')->count());
    }
}
