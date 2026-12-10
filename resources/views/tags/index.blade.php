@extends('layouts.app')

@section('title', 'Tags — Task Manager')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tags</h1>
            <p class="mt-1 text-sm text-slate-600">Shared task labels across the team. Deleting a tag detaches it from tasks without deleting the tasks.</p>
        </div>
        <a href="{{ route('tags.create') }}"
           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700">
            + Create Tag
        </a>
    </div>

    <div class="rounded-xl bg-white shadow-xs ring-1 ring-slate-200 overflow-hidden">
        @if ($tags->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm text-slate-500">No tags created yet.</p>
                <a href="{{ route('tags.create') }}" class="mt-3 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                    Create your first tag &rarr;
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Attached Tasks</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($tags as $tag)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200">
                                        {{ $tag->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $tag->tasks_count }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap space-x-3">
                                    <a href="{{ route('tags.edit', $tag) }}" class="text-slate-600 hover:text-slate-900">Edit</a>
                                    <form method="POST" action="{{ route('tags.destroy', $tag) }}" class="inline"
                                          data-confirm="Delete tag '{{ $tag->name }}'? It will be detached from {{ $tag->tasks_count }} task(s), and those tasks will remain intact.">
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

            @if ($tags->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $tags->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
