@extends('layouts.app')

@section('title', 'Dashboard — Task Manager')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-600">Overview of your projects and assigned tasks.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700">
                + New Project
            </a>
            <a href="{{ route('my-tasks.index') }}"
               class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-xs hover:bg-slate-50">
                View My Tasks
            </a>
        </div>
    </div>

    {{-- Three required metric cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <div class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">My Projects</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $myProjectsCount }}</p>
            <a href="{{ route('projects.index') }}" class="mt-3 inline-block text-xs font-medium text-indigo-600 hover:text-indigo-500">
                Manage projects &rarr;
            </a>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">Tasks Assigned to Me</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $assignedTasksCount }}</p>
            <a href="{{ route('my-tasks.index') }}" class="mt-3 inline-block text-xs font-medium text-indigo-600 hover:text-indigo-500">
                Browse all assigned tasks &rarr;
            </a>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
            <p class="text-sm font-medium text-slate-500">My Open Tasks</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $myOpenTasksCount }}</p>
            <a href="{{ route('my-tasks.index', ['status' => 'todo']) }}" class="mt-3 inline-block text-xs font-medium text-indigo-600 hover:text-indigo-500">
                View pending tasks &rarr;
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Projects --}}
        <section class="rounded-xl bg-white shadow-xs ring-1 ring-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-900">My Recent Projects</h2>
                <a href="{{ route('projects.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">See all</a>
            </div>
            @if ($recentProjects->isEmpty())
                <p class="p-6 text-sm text-slate-500">You have not created any projects yet.</p>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentProjects as $project)
                        <li class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50">
                            <div>
                                <a href="{{ route('projects.show', $project) }}" class="text-sm font-semibold text-slate-900 hover:text-indigo-600">
                                    {{ $project->name }}
                                </a>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Deadline: {{ $project->deadline ? $project->deadline->format('M d, Y') : 'No deadline' }}
                                </p>
                            </div>
                            <span class="text-xs font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                {{ $project->done_tasks_count }} / {{ $project->tasks_count }} done
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Recent Assigned Tasks --}}
        <section class="rounded-xl bg-white shadow-xs ring-1 ring-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-900">Recently Assigned to Me</h2>
                <a href="{{ route('my-tasks.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-500">See all</a>
            </div>
            @if ($recentAssignedTasks->isEmpty())
                <p class="p-6 text-sm text-slate-500">No tasks are currently assigned to you.</p>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentAssignedTasks as $task)
                        <li class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50">
                            <div class="min-w-0">
                                <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}" class="text-sm font-semibold text-slate-900 hover:text-indigo-600 truncate block">
                                    {{ $task->title }}
                                </a>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $task->project->name }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @include('partials.status-badge', ['status' => $task->status])
                                @include('partials.priority-badge', ['priority' => $task->priority])
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
