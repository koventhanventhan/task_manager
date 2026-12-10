<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the authenticated user's dashboard metrics and recent activity.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $myProjectsCount = $user->projects()->count();
        $assignedTasksCount = $user->assignedTasks()->count();
        $myOpenTasksCount = $user->assignedTasks()
            ->where('status', '!=', Task::STATUS_DONE)
            ->count();

        $recentProjects = $user->projects()
            ->withCount([
                'tasks',
                'tasks as done_tasks_count' => fn ($query) => $query->where('status', Task::STATUS_DONE),
            ])
            ->latest()
            ->take(5)
            ->get();

        $recentAssignedTasks = $user->assignedTasks()
            ->with(['project', 'tags'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'myProjectsCount',
            'assignedTasksCount',
            'myOpenTasksCount',
            'recentProjects',
            'recentAssignedTasks',
        ));
    }
}
