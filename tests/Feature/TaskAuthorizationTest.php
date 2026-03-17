<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_member_cannot_create_task(): void
    {
        $member = User::factory()->create();
        $member->syncRoles(['member']);

        $this->assertFalse(Gate::forUser($member)->allows('create', Task::class));
    }

    public function test_member_can_only_update_assigned_task(): void
    {
        $manager = User::factory()->create();
        $manager->syncRoles(['manager']);

        $member = User::factory()->create();
        $member->syncRoles(['member']);

        $otherMember = User::factory()->create();
        $otherMember->syncRoles(['member']);

        $assignedTask = Task::create([
            'title' => 'Assigned task',
            'description' => 'Task for member',
            'status' => Task::STATUS_TODO,
            'assigned_to' => $member->id,
            'created_by' => $manager->id,
            'due_date' => now()->addDay()->toDateString(),
        ]);

        $otherTask = Task::create([
            'title' => 'Other task',
            'description' => 'Task for another member',
            'status' => Task::STATUS_TODO,
            'assigned_to' => $otherMember->id,
            'created_by' => $manager->id,
            'due_date' => now()->addDay()->toDateString(),
        ]);

        $this->assertTrue(Gate::forUser($member)->allows('update', $assignedTask));
        $this->assertFalse(Gate::forUser($member)->allows('update', $otherTask));
    }

    public function test_manager_can_create_and_delete_tasks(): void
    {
        $manager = User::factory()->create();
        $manager->syncRoles(['manager']);

        $member = User::factory()->create();
        $member->syncRoles(['member']);

        $task = Task::create([
            'title' => 'Managed task',
            'description' => 'Task',
            'status' => Task::STATUS_TODO,
            'assigned_to' => $member->id,
            'created_by' => $manager->id,
            'due_date' => now()->addDay()->toDateString(),
        ]);

        $this->assertTrue(Gate::forUser($manager)->allows('create', Task::class));
        $this->assertTrue(Gate::forUser($manager)->allows('delete', $task));
    }
}
