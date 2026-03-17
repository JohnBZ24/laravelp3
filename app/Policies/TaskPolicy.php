<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
        return null;
    }
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['manager', 'member']);
    }
    public function view(User $user, Task $task): bool
    {
        if ($user->hasRole('manager')) {
            return true;
        }
        return $user->hasRole('member') && $task->assigned_to === $user->id;
    }
    public function create(User $user): bool
    {
        return $user->hasRole('manager');
    }
    public function update(User $user, Task $task): bool
    {
        if ($user->hasRole('manager')) {
            return true;
        }
        return $user->hasRole('member') && $task->assigned_to === $user->id;
    }
    public function delete(User $user, Task $task): bool
    {
        return $user->hasRole('manager');
    }
    public function deleteAny(User $user): bool
    {
        return $user->hasRole('manager');
    }
}
