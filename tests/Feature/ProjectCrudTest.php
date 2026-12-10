<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_index_is_paginated_by_10_and_includes_task_counts(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $projects = Project::factory()->count(12)->create(['user_id' => $user->id]);
        Project::factory()->count(3)->create(['user_id' => $otherUser->id]);

        $firstProject = $projects->last();
        Task::factory()->count(2)->create(['project_id' => $firstProject->id, 'status' => Task::STATUS_DONE]);
        Task::factory()->create(['project_id' => $firstProject->id, 'status' => Task::STATUS_TODO]);

        $response = $this->actingAs($user)->get(route('projects.index'));

        $response->assertOk();
        $paginated = $response->viewData('projects');
        $this->assertCount(10, $paginated);
        $this->assertSame(12, $paginated->total());

        $loadedFirst = $paginated->firstWhere('id', $firstProject->id);
        $this->assertNotNull($loadedFirst);
        $this->assertSame(3, $loadedFirst->tasks_count);
        $this->assertSame(2, $loadedFirst->done_tasks_count);
    }

    public function test_owner_can_create_update_filter_and_delete_project(): void
    {
        $owner = User::factory()->create();

        // Create
        $createResponse = $this->actingAs($owner)->post(route('projects.store'), [
            'name' => 'Internal Knowledge Base',
            'description' => 'Docs for engineering',
            'deadline' => now()->addDays(10)->toDateString(),
        ]);

        $project = Project::where('name', 'Internal Knowledge Base')->firstOrFail();
        $createResponse->assertRedirect(route('projects.show', $project));
        $createResponse->assertSessionHas('success');

        // Show with status filter
        $todoTask = Task::factory()->create(['project_id' => $project->id, 'title' => 'Alpha Todo', 'status' => Task::STATUS_TODO]);
        $doneTask = Task::factory()->create(['project_id' => $project->id, 'title' => 'Beta Done', 'status' => Task::STATUS_DONE]);

        $showFiltered = $this->actingAs($owner)->get(route('projects.show', [$project, 'status' => Task::STATUS_DONE]));
        $showFiltered->assertOk();
        $showFiltered->assertSee('Beta Done');
        $showFiltered->assertDontSee('Alpha Todo');

        // Update
        $updateResponse = $this->actingAs($owner)->put(route('projects.update', $project), [
            'name' => 'Updated Project Name',
            'description' => 'Updated desc',
            'deadline' => now()->toDateString(),
        ]);
        $updateResponse->assertRedirect(route('projects.show', $project));
        $updateResponse->assertSessionHas('success');
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'name' => 'Updated Project Name']);

        // Delete
        $deleteResponse = $this->actingAs($owner)->delete(route('projects.destroy', $project));
        $deleteResponse->assertRedirect(route('projects.index'));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $todoTask->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $doneTask->id]);
    }

    public function test_project_validation_rejects_past_deadline_and_overlong_name(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('projects.create'))->post(route('projects.store'), [
            'name' => str_repeat('x', 151),
            'deadline' => now()->subDay()->toDateString(),
        ]);

        $response->assertRedirect(route('projects.create'));
        $response->assertSessionHasErrors(['name', 'deadline']);
    }

    public function test_non_owner_gets_403_on_project_routes(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($stranger)->get(route('projects.show', $project))->assertForbidden();
        $this->actingAs($stranger)->get(route('projects.edit', $project))->assertForbidden();
        $this->actingAs($stranger)->put(route('projects.update', $project), ['name' => 'Hacked'])->assertForbidden();
        $this->actingAs($stranger)->delete(route('projects.destroy', $project))->assertForbidden();
    }
}
