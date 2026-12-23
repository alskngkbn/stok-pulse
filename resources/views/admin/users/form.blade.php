@extends('layouts.main')

@section('title', $isEdit ? 'Edit Staff Account' : 'Create Staff Account')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                Back to users
            </a>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $isEdit ? 'Edit staff account' : 'Create staff account' }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">New accounts are created as warehouse staff by default.</p>
        </div>

        <form method="POST" action="{{ $isEdit ? route('admin.users.update', $user->id) : route('admin.users.store') }}" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-sm font-semibold">Account details</h2>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="nama_lengkap" class="label">Full name</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                               required autofocus class="input {{ $errors->has('nama_lengkap') ? 'input-error' : '' }}">
                        @error('nama_lengkap')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="email" class="label">Email address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                               required class="input {{ $errors->has('email') ? 'input-error' : '' }}">
                        @error('email')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="password" class="label">
                            Password {{ $isEdit ? '(leave blank to keep the current one)' : '' }}
                        </label>
                        <input type="password" name="password" id="password" autocomplete="new-password"
                               {{ $isEdit ? '' : 'required' }} minlength="6"
                               placeholder="{{ $isEdit ? 'At least 6 characters' : 'At least 6 characters' }}"
                               class="input {{ $errors->has('password') ? 'input-error' : '' }}">
                        @error('password')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-4 flex items-start gap-2.5 rounded-lg bg-slate-50 p-3 text-xs text-slate-600 dark:bg-slate-800/60 dark:text-slate-400">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /></svg>
                    <span>Accounts are created with the staff role. The single admin account is managed separately and cannot be added or removed from this screen.</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    {{ $isEdit ? 'Save changes' : 'Create account' }}
                </button>
            </div>
        </form>
    </div>
@endsection