@extends('layouts.guest')

@section('title', 'Register — Task Manager')

@section('content')
    <h1 class="text-xl font-semibold text-slate-900 mb-6">Create your account</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Name <span class="text-rose-500">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autofocus
                   class="mt-1 block w-full rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Email address <span class="text-rose-500">*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="mt-1 block w-full rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-slate-700">Phone number <span class="text-xs font-normal text-slate-500">(Optional, UAE format: 05XXXXXXXX)</span></label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="0501234567"
                   class="mt-1 block w-full rounded-lg border {{ $errors->has('phone') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('phone')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password <span class="text-rose-500">*</span></label>
            <input id="password" name="password" type="password" required minlength="8"
                   class="mt-1 block w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm password <span class="text-rose-500">*</span></label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                   class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-xs focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 cursor-pointer">
            Register
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Sign in</a>
    </p>
@endsection
