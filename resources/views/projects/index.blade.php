@extends('layouts.app')

@section('title', 'My Projects — Task Manager')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">My Projects</h1>
            <p class="mt-1 text-sm text-slate-600">Projects you own and manage.</p>
        </div>
        <a href="{{ route('projects.create') }}"
           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700">
            + Create Project
        </a>
    </div>

    <div class="rounded-xl bg-white shadow-xs ring-1 ring-slate-200 overflow-hidden">
        @if ($projects->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm text-slate-500">You don't have any projects yet.</p>
                <a href="{{ route('projects.create') }}" class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                    Create your first project &rarr;
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Project</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Deadline</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Total Tasks</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Done Tasks</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($projects as $project)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('projects.show', $project) }}" class="text-sm font-semibold text-slate-900 hover:text-indigo-600">
                                        {{ $project->name }}
                                    </a>
                                    @if ($project->description)
                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $project->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                                    {{ $project->deadline ? $project->deadline->format('M d, Y') : '—' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700 font-medium">
                                    {{ $project->tasks_count }}
                                </td>
                                <td class="px-6 py-4 text-sm text-emerald-700 font-medium">
                                    {{ $project->done_tasks_count }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap space-x-3">
                                    <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:text-indigo-800">View</a>
                                    <a href="{{ route('projects.edit', $project) }}" class="text-slate-600 hover:text-slate-900">Edit</a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline"
                                          data-confirm="Delete project '{{ $project->name }}'? All tasks inside it will also be deleted.">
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

            @if ($projects->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $projects->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
