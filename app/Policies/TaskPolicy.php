<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Project owner or task assignee can view the task.
     */
    public function view(User $user, Task $task): bool
    {
        $task->loadMissing('project');

        return $task->project->user_id === $user->id || $task->assigned_to === $user->id;
    }

    /**
     * Only the project owner can create tasks in the project.
     */
    public function create(User $user, Project $project): bool
    {
        return $project->user_id === $user->id;
    }

    /**
     * Only the project owner can edit/update full task details.
     */
    public function update(User $user, Task $task): bool
    {
        $task->loadMissing('project');

        return $task->project->user_id === $user->id;
    }

    /**
     * Only the project owner can delete a task.
     */
    public function delete(User $user, Task $task): bool
    {
        $task->loadMissing('project');

        return $task->project->user_id === $user->id;
    }

    /**
     * Both project owner and the assigned user can change the task status.
     */
    public function updateStatus(User $user, Task $task): bool
    {
        $task->loadMissing('project');

        return $task->project->user_id === $user->id || $task->assigned_to === $user->id;
    }
}
