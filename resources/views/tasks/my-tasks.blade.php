@extends('layouts.app')

@section('title', 'My Tasks — Task Manager')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">My Tasks</h1>
        <p class="mt-1 text-sm text-slate-600">All tasks assigned to you across projects.</p>
    </div>

    {{-- Filters & Search --}}
    <form method="GET" action="{{ route('my-tasks.index') }}" class="mb-6 rounded-xl bg-white p-4 shadow-xs ring-1 ring-slate-200">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            <div>
                <label for="search" class="block text-xs font-medium text-slate-600">Search by title</label>
                <input id="search" name="search" type="text" value="{{ $search }}" placeholder="Search task title..."
                       class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <label for="status" class="block text-xs font-medium text-slate-600">Status</label>
                <select id="status" name="status"
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\Task::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="priority" class="block text-xs font-medium text-slate-600">Priority</label>
                <select id="priority" name="priority"
                        class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="">All Priorities</option>
                    @foreach (\App\Models\Task::PRIORITY_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($activePriority === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 cursor-pointer">
                    Filter
                </button>
                @if ($activeStatus || $activePriority || $search !== '')
                    <a href="{{ route('my-tasks.index') }}"
                       class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="rounded-xl bg-white shadow-xs ring-1 ring-slate-200 overflow-hidden">
        @if ($tasks->isEmpty())
            <p class="p-10 text-center text-sm text-slate-500">No assigned tasks match your criteria.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Task</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Project</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Priority</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tags</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Due Date</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Quick Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($tasks as $task)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}" class="text-sm font-semibold text-slate-900 hover:text-indigo-600">
                                        {{ $task->title }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    <div class="font-medium text-slate-800">{{ $task->project->name }}</div>
                                    <div class="text-xs text-slate-400">Owner: {{ $task->project->owner->name }}</div>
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
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('projects.tasks.update-status', [$task->project, $task]) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="rounded-md border border-slate-300 bg-white px-2 py-1 text-xs text-slate-700 focus:border-indigo-500 focus:outline-none">
                                            @foreach (\App\Models\Task::STATUS_LABELS as $value => $label)
                                                <option value="{{ $value }}" @selected($task->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($tasks->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $tasks->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
