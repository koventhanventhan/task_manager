@extends('layouts.app')

@section('title', 'Edit Task — ' . $task->title)

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('projects.tasks.show', [$project, $task]) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to Task</a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Edit Task</h1>
            <p class="text-sm text-slate-500">Project: {{ $project->name }}</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-xs ring-1 ring-slate-200">
            <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}">
                @csrf
                @method('PUT')

                @include('tasks._form', ['task' => $task])

                <div class="mt-6 flex items-center justify-end gap-3">
                    <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                       class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
