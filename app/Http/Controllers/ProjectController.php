<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a paginated list of the authenticated user's projects.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Project::class);

        $projects = $request->user()
            ->projects()
            ->withCount([
                'tasks',
                'tasks as done_tasks_count' => fn ($query) => $query->where('status', Task::STATUS_DONE),
            ])
            ->latest()
            ->latest('id')
            ->paginate(10);

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        Gate::authorize('create', Project::class);

        return view('projects.create');
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        Gate::authorize('create', Project::class);

        $project = $request->user()->projects()->create($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified project and its tasks (optionally filtered by status).
     */
    public function show(Request $request, Project $project): View
    {
        Gate::authorize('view', $project);

        $status = $request->query('status');
        $activeStatus = in_array($status, Task::STATUSES, true) ? $status : null;

        $project->loadCount([
            'tasks',
            'tasks as done_tasks_count' => fn ($query) => $query->where('status', Task::STATUS_DONE),
        ]);

        $tasks = $project->tasks()
            ->with(['assignee', 'tags'])
            ->when($activeStatus, fn ($query) => $query->where('status', $activeStatus))
            ->latest()
            ->get();

        return view('projects.show', [
            'project' => $project,
            'tasks' => $tasks,
            'activeStatus' => $activeStatus,
        ]);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $project->update($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
