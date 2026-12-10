<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Redirect project task index requests to the parent project page.
     */
    public function index(Project $project): RedirectResponse
    {
        Gate::authorize('view', $project);

        return redirect()->route('projects.show', $project);
    }

    /**
     * Show the form for creating a new task inside a project.
     */
    public function create(Project $project): View
    {
        Gate::authorize('create', [Task::class, $project]);

        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $tags = Tag::orderBy('name')->get(['id', 'name']);

        return view('tasks.create', compact('project', 'users', 'tags'));
    }

    /**
     * Store a newly created task inside the project and sync its tags.
     */
    public function store(StoreTaskRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('create', [Task::class, $project]);

        $validated = $request->validated();

        $task = $project->tasks()->create(Arr::except($validated, ['tags']));
        $task->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified task.
     */
    public function show(Project $project, Task $task): View
    {
        $task->setRelation('project', $project);
        Gate::authorize('view', $task);

        $task->load(['project.owner', 'assignee', 'tags']);

        return view('tasks.show', compact('project', 'task'));
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Project $project, Task $task): View
    {
        $task->setRelation('project', $project);
        Gate::authorize('update', $task);

        $task->load('tags');
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $tags = Tag::orderBy('name')->get(['id', 'name']);

        return view('tasks.edit', compact('project', 'task', 'users', 'tags'));
    }

    /**
     * Update the specified task and sync its tags.
     */
    public function update(UpdateTaskRequest $request, Project $project, Task $task): RedirectResponse
    {
        $task->setRelation('project', $project);
        Gate::authorize('update', $task);

        $validated = $request->validated();

        $task->update(Arr::except($validated, ['tags']));
        $task->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('projects.tasks.show', [$project, $task])
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Allow the project owner or assigned user to update only the task's status.
     */
    public function updateStatus(UpdateTaskStatusRequest $request, Project $project, Task $task): RedirectResponse
    {
        $task->setRelation('project', $project);
        Gate::authorize('updateStatus', $task);

        $task->update([
            'status' => $request->validated('status'),
        ]);

        return back()->with('success', 'Task status updated successfully.');
    }

    /**
     * Soft-delete the specified task.
     */
    public function destroy(Project $project, Task $task): RedirectResponse
    {
        $task->setRelation('project', $project);
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task deleted successfully.');
    }
}
