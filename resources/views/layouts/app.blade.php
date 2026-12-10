<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Task Manager'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-lg font-bold text-indigo-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Task Manager</span>
                    </a>

                    <div class="hidden sm:flex sm:items-center sm:gap-1">
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('projects.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('projects.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Projects
                        </a>
                        <a href="{{ route('my-tasks.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('my-tasks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            My Tasks
                        </a>
                        <a href="{{ route('tags.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tags.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Tags
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline text-sm text-slate-600">
                        Signed in as <strong class="font-semibold text-slate-900">{{ auth()->user()->name }}</strong>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-xs hover:bg-slate-50 cursor-pointer">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="sm:hidden border-t border-slate-100 px-4 py-2 flex flex-wrap gap-2">
            <a href="{{ route('dashboard') }}" class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('projects.index') }}" class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('projects.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Projects</a>
            <a href="{{ route('my-tasks.index') }}" class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('my-tasks.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">My Tasks</a>
            <a href="{{ route('tags.index') }}" class="px-2.5 py-1 rounded text-xs font-medium {{ request()->routeIs('tags.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600' }}">Tags</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-semibold ml-4 cursor-pointer">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-center justify-between rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-semibold ml-4 cursor-pointer">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Reusable Delete Confirmation Modal --}}
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 px-4">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
            <h3 class="text-lg font-semibold text-slate-900">Confirm Deletion</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm text-slate-600">Are you sure you want to delete this item?</p>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="confirm-modal-cancel"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="confirm-modal-submit"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700 cursor-pointer">
                    Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('confirm-modal');
            const messageEl = document.getElementById('confirm-modal-message');
            const cancelBtn = document.getElementById('confirm-modal-cancel');
            const submitBtn = document.getElementById('confirm-modal-submit');
            let pendingForm = null;

            document.querySelectorAll('form[data-confirm]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }
                    event.preventDefault();
                    pendingForm = form;
                    messageEl.textContent = form.dataset.confirm || 'Are you sure you want to delete this item?';
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            cancelBtn.addEventListener('click', () => {
                pendingForm = null;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });

            submitBtn.addEventListener('click', () => {
                if (pendingForm) {
                    pendingForm.dataset.confirmed = 'true';
                    pendingForm.submit();
                }
            });
        });
    </script>
</body>
</html>
