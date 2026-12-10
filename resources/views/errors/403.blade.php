@extends('layouts.app')

@section('title', '403 Forbidden — Task Manager')

@section('content')
    <div class="max-w-lg mx-auto py-16 text-center">
        <p class="text-sm font-semibold text-rose-600 uppercase tracking-wider">403 Forbidden</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">Access Denied</h1>
        <p class="mt-3 text-sm text-slate-600">
            You do not have permission to view or modify this resource.
        </p>
        <div class="mt-6">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700">
                Return to Dashboard
            </a>
        </div>
    </div>
@endsection
