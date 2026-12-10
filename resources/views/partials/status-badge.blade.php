@php
    $classes = match ($status) {
        'todo' => 'bg-slate-100 text-slate-700 ring-slate-300',
        'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'done' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-300',
    };
    $label = \App\Models\Task::STATUS_LABELS[$status] ?? ucfirst($status);
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    {{ $label }}
</span>
