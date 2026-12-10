<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyTaskController extends Controller
{
    /**
     * Display all tasks assigned to the authenticated user with filters and search.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $priority = $request->query('priority');
        $search = trim((string) $request->query('search', ''));

        $activeStatus = in_array($status, Task::STATUSES, true) ? $status : null;
        $activePriority = in_array($priority, Task::PRIORITIES, true) ? $priority : null;

        $tasks = $request->user()
            ->assignedTasks()
            ->with(['project.owner', 'tags'])
            ->when($activeStatus, fn ($query) => $query->where('status', $activeStatus))
            ->when($activePriority, fn ($query) => $query->where('priority', $activePriority))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tasks.my-tasks', [
            'tasks' => $tasks,
            'activeStatus' => $activeStatus,
            'activePriority' => $activePriority,
            'search' => $search,
        ]);
    }
}
