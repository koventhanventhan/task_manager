@php
    $selectedTagIds = $errors->any()
        ? old('tags', [])
        : (isset($task) ? $task->tags->pluck('id')->all() : []);
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-medium text-slate-700">Title <span class="text-rose-500">*</span></label>
        <input id="title" name="title" type="text" maxlength="255" required
               value="{{ old('title', $task->title ?? '') }}"
               class="mt-1 block w-full rounded-lg border {{ $errors->has('title') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        @error('title')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="mt-1 block w-full rounded-lg border {{ $errors->has('description') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('description', $task->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-rose-500">*</span></label>
            <select id="status" name="status" required
                    class="mt-1 block w-full rounded-lg border {{ $errors->has('status') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @foreach (\App\Models\Task::STATUS_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $task->status ?? \App\Models\Task::STATUS_TODO) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="priority" class="block text-sm font-medium text-slate-700">Priority <span class="text-rose-500">*</span></label>
            <select id="priority" name="priority" required
                    class="mt-1 block w-full rounded-lg border {{ $errors->has('priority') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @foreach (\App\Models\Task::PRIORITY_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', $task->priority ?? \App\Models\Task::PRIORITY_MEDIUM) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('priority')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="assigned_to" class="block text-sm font-medium text-slate-700">Assignee</label>
            <select id="assigned_to" name="assigned_to"
                    class="mt-1 block w-full rounded-lg border {{ $errors->has('assigned_to') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <option value="">— Unassigned —</option>
                @foreach ($users as $userOption)
                    <option value="{{ $userOption->id }}" @selected((string) old('assigned_to', $task->assigned_to ?? '') === (string) $userOption->id)>
                        {{ $userOption->name }} ({{ $userOption->email }})
                    </option>
                @endforeach
            </select>
            @error('assigned_to')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium text-slate-700">Due Date</label>
            <input id="due_date" name="due_date" type="date"
                   value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                   class="mt-1 block w-full rounded-lg border {{ $errors->has('due_date') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('due_date')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <span class="block text-sm font-medium text-slate-700 mb-2">Tags</span>
        @if ($tags->isEmpty())
            <p class="text-xs text-slate-500">No tags available yet. <a href="{{ route('tags.create') }}" class="text-indigo-600 underline">Create one</a>.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 rounded-lg border border-slate-200 p-3 bg-slate-50">
                @foreach ($tags as $tag)
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               @checked(in_array($tag->id, $selectedTagIds))
                               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
        @endif
        @error('tags')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
        @error('tags.*')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>
