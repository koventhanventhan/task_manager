<div>
    <label for="name" class="block text-sm font-medium text-slate-700">Tag Name <span class="text-rose-500">*</span></label>
    <input id="name" name="name" type="text" maxlength="50" required autofocus
           value="{{ old('name', $tag->name ?? '') }}"
           class="mt-1 block w-full rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
    @error('name')
        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
    @enderror
</div>
