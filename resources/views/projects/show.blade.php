@extends('layouts.app')

@section('title', $project->name . ' — Task Manager')

@section('content')
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to Projects</a>

        <div class="mt-3 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $project->name }}</h1>
                @if ($project->description)
                    <p class="mt-2 text-sm text-slate-600 max-w-3xl">{{ $project->description }}</p>
                @endif
                <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                    <span>Deadline: <strong class="text-slate-800">{{ $project->deadline ? $project->deadline->format('M d, Y') : 'None' }}</strong></span>
                    <span>Total Tasks: <strong class="text-slate-800">{{ $project->tasks_count }}</strong></span>
                    <span>Done: <strong class="text-emerald-700">{{ $project->done_tasks_count }}</strong></span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('projects.tasks.create', $project) }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700">
                    + Add Task
                </a>
                <a href="{{ route('projects.edit', $project) }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Edit Project
                </a>
                <form method="POST" action="{{ route('projects.destroy', $project) }}"
                      data-confirm="Delete project '{{ $project->name }}'? All tasks inside it will also be deleted.">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-lg border border-rose-300 bg-white px-4 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">
                        Delete Project
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Filter Tasks by Status --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('projects.show', $project) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $activeStatus === null ? 'bg-indigo-600 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                All
            </a>
            @foreach (\App\Models\Task::STATUS_LABELS as $value => $label)
                <a href="{{ route('projects.show', [$project, 'status' => $value]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $activeStatus === $value ? 'bg-indigo-600 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Tasks List --}}
    <div class="rounded-xl bg-white shadow-xs ring-1 ring-slate-200 overflow-hidden">
        @if ($tasks->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm text-slate-500">
                    {{ $activeStatus ? 'No tasks match the selected status.' : 'No tasks in this project yet.' }}
                </p>
                <a href="{{ route('projects.tasks.create', $project) }}" class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                    Add a task &rarr;
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Task</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Assignee</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tags</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Due Date</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($tasks as $task)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('projects.tasks.show', [$project, $task]) }}" class="text-sm font-semibold text-slate-900 hover:text-indigo-600">
                                        {{ $task->title }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    {{ $task->assignee ? $task->assignee->name : 'Unassigned' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @include('partials.status-badge', ['status' => $task->status])
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @include('partials.priority-badge', ['priority' => $task->priority])
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($task->tags as $tag)
                                            <span class="inline-flex items-center rounded bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                                                {{ $tag->name }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-slate-400">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    {{ $task->due_date ? $task->due_date->format('M d, Y') : '—' }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap space-x-3">
                                    <a href="{{ route('projects.tasks.show', [$project, $task]) }}" class="text-indigo-600 hover:text-indigo-800">View</a>
                                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="text-slate-600 hover:text-slate-900">Edit</a>
                                    <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}" class="inline"
                                          data-confirm="Delete task '{{ $task->title }}'?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
