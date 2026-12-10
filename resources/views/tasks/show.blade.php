@extends('layouts.app')

@section('title', $task->title . ' — Task Manager')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                @can('view', $project)
                    <a href="{{ route('projects.show', $project) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to {{ $project->name }}</a>
                @else
                    <a href="{{ route('my-tasks.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to My Tasks</a>
                @endcan
            </div>

            @can('update', $task)
                <div class="flex items-center gap-2">
                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                       class="rounded-lg border border-slate-300 bg-white px-3.5 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Edit Task
                    </a>
                    @can('delete', $task)
                        <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                              data-confirm="Delete task '{{ $task->title }}'?">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="rounded-lg border border-rose-300 bg-white px-3.5 py-1.5 text-sm font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">
                                Delete
                            </button>
                        </form>
                    @endcan
                </div>
            @endcan
        </div>

        <div class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200 space-y-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    @include('partials.status-badge', ['status' => $task->status])
                    @include('partials.priority-badge', ['priority' => $task->priority])
                </div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $task->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Project: <strong class="text-slate-800">{{ $project->name }}</strong>
                    &middot; Owner: <strong class="text-slate-800">{{ $project->owner->name }}</strong>
                </p>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Description</h2>
                <p class="mt-2 text-sm text-slate-700 whitespace-pre-line">
                    {{ $task->description ?: 'No description provided.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-slate-100 pt-4 text-sm">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Assigned To</span>
                    <span class="mt-1 block text-slate-800 font-medium">
                        {{ $task->assignee ? $task->assignee->name . ' (' . $task->assignee->email . ')' : 'Unassigned' }}
                    </span>
                </div>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Due Date</span>
                    <span class="mt-1 block text-slate-800 font-medium">
                        {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                    </span>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-2">Tags</span>
                <div class="flex flex-wrap gap-2">
                    @forelse ($task->tags as $tag)
                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200">
                            {{ $tag->name }}
                        </span>
                    @empty
                        <span class="text-sm text-slate-500">No tags attached.</span>
                    @endforelse
                </div>
            </div>

            @can('updateStatus', $task)
                <div class="border-t border-slate-200 pt-5">
                    <h2 class="text-sm font-semibold text-slate-900 mb-3">Update Status</h2>
                    <form method="POST" action="{{ route('projects.tasks.update-status', [$project, $task]) }}" class="flex flex-wrap items-end gap-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="sr-only">Status</label>
                            <select id="status" name="status"
                                    class="rounded-lg border {{ $errors->has('status') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                @foreach (\App\Models\Task::STATUS_LABELS as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $task->status) === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 cursor-pointer">
                            Update Status
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
@endsection
