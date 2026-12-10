<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_and_update_task_with_tag_sync(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $owner->id]);
        $tagBug = Tag::factory()->create(['name' => 'Bug']);
        $tagUrgent = Tag::factory()->create(['name' => 'Urgent']);
        $tagDesign = Tag::factory()->create(['name' => 'Design']);

        $storeResponse = $this->actingAs($owner)->post(route('projects.tasks.store', $project), [
            'title' => 'Fix header alignment',
            'description' => 'Navbar wraps on mobile.',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_HIGH,
            'assigned_to' => $assignee->id,
            'due_date' => now()->addDays(4)->toDateString(),
            'tags' => [$tagBug->id, $tagUrgent->id],
        ]);

        $storeResponse->assertRedirect(route('projects.show', $project));
        $storeResponse->assertSessionHas('success');

        $task = Task::where('title', 'Fix header alignment')->firstOrFail();
        $this->assertEqualsCanonicalizing([$tagBug->id, $tagUrgent->id], $task->tags()->pluck('tags.id')->all());

        // Update syncs tags (Bug removed, Design added)
        $updateResponse = $this->actingAs($owner)->put(route('projects.tasks.update', [$project, $task]), [
            'title' => 'Fix header alignment v2',
            'description' => 'Updated.',
            'status' => Task::STATUS_IN_PROGRESS,
            'priority' => Task::PRIORITY_MEDIUM,
            'assigned_to' => $assignee->id,
            'tags' => [$tagDesign->id],
        ]);

        $updateResponse->assertRedirect(route('projects.tasks.show', [$project, $task]));
        $updateResponse->assertSessionHas('success');
        $this->assertEquals([$tagDesign->id], $task->fresh()->tags()->pluck('tags.id')->all());
    }

    public function test_task_form_request_validation_enforces_allowed_values_and_foreign_keys(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $owner->id]);

        $response = $this->actingAs($owner)
            ->from(route('projects.tasks.create', $project))
            ->post(route('projects.tasks.store', $project), [
                'title' => '',
                'status' => 'invalid_status',
                'priority' => 'critical',
                'assigned_to' => 99999,
                'tags' => [88888],
            ]);

        $response->assertRedirect(route('projects.tasks.create', $project));
        $response->assertSessionHasErrors(['title', 'status', 'priority', 'assigned_to', 'tags.0']);
    }

    public function test_assignee_can_view_and_update_status_only_while_other_users_get_403(): void
    {
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $stranger = User::factory()->create();

        $project = Project::factory()->create(['user_id' => $owner->id]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
            'status' => Task::STATUS_TODO,
        ]);

        // Assignee can view task and change status
        $this->actingAs($assignee)->get(route('projects.tasks.show', [$project, $task]))->assertOk();
        $this->actingAs($assignee)->patch(route('projects.tasks.update-status', [$project, $task]), [
            'status' => Task::STATUS_DONE,
        ])->assertRedirect();

        $this->assertSame(Task::STATUS_DONE, $task->fresh()->status);

        // Assignee cannot edit, full-update, or delete the task
        $this->actingAs($assignee)->get(route('projects.tasks.edit', [$project, $task]))->assertForbidden();
        $this->actingAs($assignee)->put(route('projects.tasks.update', [$project, $task]), [
            'title' => 'Trying to edit',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_LOW,
        ])->assertForbidden();
        $this->actingAs($assignee)->delete(route('projects.tasks.destroy', [$project, $task]))->assertForbidden();

        // Stranger gets 403 on everything
        $this->actingAs($stranger)->get(route('projects.tasks.create', $project))->assertForbidden();
        $this->actingAs($stranger)->get(route('projects.tasks.show', [$project, $task]))->assertForbidden();
        $this->actingAs($stranger)->patch(route('projects.tasks.update-status', [$project, $task]), [
            'status' => Task::STATUS_TODO,
        ])->assertForbidden();
        $this->actingAs($stranger)->delete(route('projects.tasks.destroy', [$project, $task]))->assertForbidden();

        // Owner can delete (soft delete)
        $this->actingAs($owner)->delete(route('projects.tasks.destroy', [$project, $task]))
            ->assertRedirect(route('projects.show', $project));
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_my_tasks_filters_by_status_priority_and_title_search(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $user->id,
            'title' => 'Deploy Billing Service',
            'status' => Task::STATUS_IN_PROGRESS,
            'priority' => Task::PRIORITY_HIGH,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'assigned_to' => $user->id,
            'title' => 'Update Footer Copy',
            'status' => Task::STATUS_TODO,
            'priority' => Task::PRIORITY_LOW,
        ]);

        $response = $this->actingAs($user)->get(route('my-tasks.index', [
            'status' => Task::STATUS_IN_PROGRESS,
            'priority' => Task::PRIORITY_HIGH,
            'search' => 'Billing',
        ]));

        $response->assertOk();
        $response->assertSee('Deploy Billing Service');
        $response->assertDontSee('Update Footer Copy');
    }
}
