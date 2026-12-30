@extends('layouts.main')

@section('title', 'Users')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title mt-1">Users</h1>
            <p class="page-desc">Manage warehouse accounts. The system allows a single admin account.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            <x-icon name="bx-plus" class="h-4 w-4" />
            Add Staff Account
        </a>
    </div>

    @if ($admin)
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-brand-200 bg-brand-50 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-white text-brand-600 dark:bg-slate-900 dark:text-brand-400">
                <x-icon name="bx-info-circle" class="h-5 w-5 shrink-0" />
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-brand-800 dark:text-brand-300">Primary admin account</p>
                <p class="mt-0.5 text-sm text-brand-700/80 dark:text-brand-400/80">
                    {{ $admin->nama_lengkap }} · {{ $admin->email }} — protected: it cannot be deleted or demoted.
                </p>
            </div>
        </div>
    @else
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
            No admin account found. Run the seeder to create one.
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3.5 dark:border-slate-800">
            <h2 class="text-sm font-semibold">Staff accounts</h2>
            <span class="badge bg-slate-100 text-slate-600 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700">{{ number_format($pegawaiList->count()) }} {{ $pegawaiList->count() === 1 ? 'Staff' : 'Staff' }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th class="w-16">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Activity</th>
                        <th class="text-right pr-5">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawaiList as $index => $pegawai)
                        <tr>
                            <td class="pl-5 text-slate-500 dark:text-slate-400">{{ $index + 1 }}</td>
                            <td class="pr-5">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-200 text-xs font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-100">
                                        {{ strtoupper(substr($pegawai->nama_lengkap, 0, 2)) }}
                                    </span>
                                    <span class="font-medium text-slate-800 dark:text-slate-100">{{ $pegawai->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="pr-5 text-slate-600 dark:text-slate-300">{{ $pegawai->email }}</td>
                            <td class="pr-5">
                                <div class="flex flex-wrap gap-1.5 text-xs">
                                    <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30">{{ number_format($pegawai->barang_masuk) }} in</span>
                                    <span class="badge bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/30">{{ number_format($pegawai->barang_keluar) }} out</span>
                                </div>
                            </td>
                            <td class="pr-5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.edit', $pegawai->id) }}" class="grid h-10 w-10 place-items-center rounded-lg text-brand-600 hover:bg-brand-50 hover:text-brand-700 dark:text-brand-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-300" title="Edit account">
                                        <x-icon name="bx-edit" class="h-4 w-4 shrink-0" />
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $pegawai->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete the account for {{ $pegawai->nama_lengkap }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-10 w-10 place-items-center rounded-lg text-brand-600 hover:bg-brand-50 hover:text-brand-700 dark:text-brand-400 dark:hover:bg-brand-500/10 dark:hover:text-brand-300" title="Delete account">
                                            <x-icon name="bx-trash" class="h-4 w-4 shrink-0" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-16 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800">
                                        <x-icon name="bx-user" class="h-6 w-6 shrink-0" />
                                    </span>
                                    <p class="mt-3 text-sm font-medium text-slate-700 dark:text-slate-200">No staff accounts yet</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Add the first person who should record stock movements.</p>
                                    <a href="{{ route('admin.users.create') }}" class="btn-primary mt-4 btn-sm">Add Staff Account</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection