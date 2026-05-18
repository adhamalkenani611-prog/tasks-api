<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_and_get_profile(): void
    {
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Adham',
            'email' => 'adham@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'device_name' => 'flutter-test',
        ]);

        $registerResponse
            ->assertCreated()
            ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token', 'token_type'])
            ->assertJsonPath('token_type', 'Bearer');

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'adham@example.com',
            'password' => 'password123',
        ]);

        $token = $loginResponse->assertOk()->json('token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'adham@example.com');
    }

    public function test_authenticated_user_can_manage_only_their_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $token = $user->createToken('test-device')->plainTextToken;
        $otherTask = Task::factory()->for($otherUser)->create();

        $createdTaskId = $this->withToken($token)
            ->postJson('/api/tasks', [
                'title' => 'Prepare Flutter API',
                'content' => 'Build auth and task endpoints.',
                'priority' => 4,
                'status' => Task::STATUS_IN_PROGRESS,
            ])
            ->assertCreated()
            ->assertJsonPath('title', 'Prepare Flutter API')
            ->json('id');

        $this->withToken($token)
            ->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Prepare Flutter API'])
            ->assertJsonMissing(['id' => $otherTask->id]);

        $this->withToken($token)
            ->patchJson("/api/tasks/{$createdTaskId}", [
                'status' => Task::STATUS_COMPLETED,
            ])
            ->assertOk()
            ->assertJsonPath('status', Task::STATUS_COMPLETED)
            ->assertJsonStructure(['completed_at']);

        $this->withToken($token)
            ->getJson("/api/tasks/{$otherTask->id}")
            ->assertNotFound();

        $this->withToken($token)
            ->deleteJson("/api/tasks/{$createdTaskId}")
            ->assertOk()
            ->assertJsonPath('message', 'تم حذف المهمة بنجاح.');
    }
}
