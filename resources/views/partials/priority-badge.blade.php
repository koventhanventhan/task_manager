@php
    $classes = match ($priority) {
        'low' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'medium' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'high' => 'bg-rose-50 text-rose-700 ring-rose-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-300',
    };
    $label = \App\Models\Task::PRIORITY_LABELS[$priority] ?? ucfirst($priority);
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    {{ $label }}
</span>
