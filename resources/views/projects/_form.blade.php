@php
    $isEdit = isset($project);
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Project Name <span class="text-rose-500">*</span></label>
        <input id="name" name="name" type="text" maxlength="150" required
               value="{{ old('name', $project->name ?? '') }}"
               class="mt-1 block w-full rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        @error('name')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="mt-1 block w-full rounded-lg border {{ $errors->has('description') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="deadline" class="block text-sm font-medium text-slate-700">Deadline <span class="text-xs font-normal text-slate-500">(Optional, today or later)</span></label>
        <input id="deadline" name="deadline" type="date"
               value="{{ old('deadline', isset($project) && $project->deadline ? $project->deadline->format('Y-m-d') : '') }}"
               class="mt-1 block w-full rounded-lg border {{ $errors->has('deadline') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        @error('deadline')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>
