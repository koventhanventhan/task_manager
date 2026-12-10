<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_any_logged_in_user_can_crud_tags_and_deleting_detaches_without_deleting_tasks(): void
    {
        $user = User::factory()->create();

        // Create
        $this->actingAs($user)->post(route('tags.store'), ['name' => 'Security'])
            ->assertRedirect(route('tags.index'))
            ->assertSessionHas('success');

        $tag = Tag::where('name', 'Security')->firstOrFail();

        // Duplicate validation
        $this->actingAs($user)->from(route('tags.create'))->post(route('tags.store'), ['name' => 'Security'])
            ->assertRedirect(route('tags.create'))
            ->assertSessionHasErrors('name');

        // Update
        $this->actingAs($user)->put(route('tags.update', $tag), ['name' => 'SecOps'])
            ->assertRedirect(route('tags.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('tags', ['id' => $tag->id, 'name' => 'SecOps']);

        // Attach to task then delete tag
        $task = Task::factory()->create();
        $task->tags()->attach($tag->id);

        $this->actingAs($user)->delete(route('tags.destroy', $tag))
            ->assertRedirect(route('tags.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
        $this->assertDatabaseMissing('tag_task', ['tag_id' => $tag->id]);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'deleted_at' => null]);
    }
}
