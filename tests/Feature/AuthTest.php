<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_uae_phone_and_is_logged_in_and_redirected(): void
    {
        $response = $this->post('/register', [
            'name' => 'Amina Ali',
            'email' => 'amina@example.com',
            'phone' => '0509876543',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'amina@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('0509876543', $user->phone);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_user_can_register_without_optional_phone(): void
    {
        $response = $this->post('/register', [
            'name' => 'No Phone User',
            'email' => 'nophone@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'nophone@example.com',
            'phone' => null,
        ]);
    }

    public function test_registration_validates_fields_and_uae_phone_format(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->from('/register')->post('/register', [
            'name' => str_repeat('a', 101),
            'email' => 'taken@example.com',
            'phone' => '0412345678', // invalid UAE mobile prefix (must start with 05)
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors(['name', 'email', 'phone', 'password']);
        $this->assertGuest();
    }

    public function test_login_with_valid_and_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Wrong password keeps email input and returns error
        $badResponse = $this->from('/login')->post('/login', [
            'email' => 'login@example.com',
            'password' => 'wrong-pass',
        ]);

        $badResponse->assertRedirect('/login');
        $badResponse->assertSessionHasErrors('email');
        $this->assertSame('login@example.com', session()->getOldInput('email'));
        $this->assertGuest();

        // Valid credentials log in and redirect to dashboard
        $goodResponse = $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'password123',
        ]);

        $goodResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        // Logout
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guests_are_redirected_to_login_from_protected_pages(): void
    {
        $project = Project::factory()->create();

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/projects')->assertRedirect(route('login'));
        $this->get('/projects/' . $project->id)->assertRedirect(route('login'));
        $this->get('/my-tasks')->assertRedirect(route('login'));
        $this->get('/tags')->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_the_three_required_metrics(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        // 2 projects owned by user
        $project1 = Project::factory()->create(['user_id' => $user->id]);
        $project2 = Project::factory()->create(['user_id' => $user->id]);
        $otherProject = Project::factory()->create(['user_id' => $otherUser->id]);

        // 3 tasks assigned to user (2 open, 1 done) across own & other projects
        Task::factory()->create(['project_id' => $project1->id, 'assigned_to' => $user->id, 'status' => Task::STATUS_TODO]);
        Task::factory()->create(['project_id' => $otherProject->id, 'assigned_to' => $user->id, 'status' => Task::STATUS_IN_PROGRESS]);
        Task::factory()->create(['project_id' => $project2->id, 'assigned_to' => $user->id, 'status' => Task::STATUS_DONE]);
        // Task assigned to otherUser should not count for $user
        Task::factory()->create(['project_id' => $project1->id, 'assigned_to' => $otherUser->id, 'status' => Task::STATUS_TODO]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('myProjectsCount', 2);
        $response->assertViewHas('assignedTasksCount', 3);
        $response->assertViewHas('myOpenTasksCount', 2);
    }
}
