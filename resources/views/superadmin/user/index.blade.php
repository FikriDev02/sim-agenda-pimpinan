
@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Manajemen Pengguna</h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola akun dan hak akses pengguna sistem.
            </p>
        </div>

        <a href="{{ route('users.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
            </svg>
            Tambah Pengguna
        </a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <svg class="mt-0.5 size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <svg class="mt-0.5 size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @php
            $statistics = [
                ['label' => 'Total Pengguna', 'value' => $stats['total'], 'color' => 'slate'],
                ['label' => 'Pemohon', 'value' => $stats['pemohon'], 'color' => 'blue'],
                ['label' => 'Staf Pimpinan', 'value' => $stats['staff'], 'color' => 'amber'],
                ['label' => 'Pimpinan', 'value' => $stats['pimpinan'], 'color' => 'purple'],
                ['label' => 'Superadmin', 'value' => $stats['superadmin'], 'color' => 'rose'],
            ];
        @endphp

        @foreach ($statistics as $item)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    {{ $item['label'] }}
                </p>
                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ number_format($item['value']) }}
                </p>
            </div>
        @endforeach

    </div>

    {{-- User Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Filter --}}
        <div class="border-b border-slate-200 p-4 sm:p-5">
            <form action="{{ route('users.index') }}" method="GET"
                class="flex flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-width="2" d="m21 21-4.3-4.3"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau email pengguna..."
                        class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10"
                    >
                </div>

                <select
                    name="role"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                    <option value="">Semua Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected(request('role') === $role->name)>
                            {{ str_replace('_', ' ', ucfirst($role->name)) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Filter
                </button>

                @if (request()->hasAny(['search', 'role']))
                    <a href="{{ route('users.index') }}"
                        class="rounded-lg border border-slate-200 px-4 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table Header --}}
        <div class="flex items-center justify-between px-4 py-4 sm:px-5">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Daftar Pengguna</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    dari {{ $users->total() }} pengguna
                </p>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-y border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Pengguna</th>
                        <th class="px-5 py-3 font-semibold">Role</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Terdaftar</th>
                        <th class="px-5 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        @php
                            $roleName = $user->roles->first()?->name ?? 'Belum ada role';
                            $statusAction = $user->is_active ? 'menonaktifkan' : 'mengaktifkan';
                            $statusConfirmMessage = "Apakah Anda yakin ingin {$statusAction} akun {$user->name}?";

                            $roleClasses = match ($roleName) {
                                'superadmin' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                'pimpinan' => 'bg-purple-50 text-purple-700 ring-purple-200',
                                'staff_pimpinan' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                'pemohon' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                default => 'bg-slate-100 text-slate-600 ring-slate-200',
                            };
                        @endphp

                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary-muted text-sm font-semibold text-primary">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $user->name }}
                                            @if ($user->id === auth()->id())
                                                <span class="ml-1 text-xs font-normal text-slate-400">(Anda)</span>
                                            @endif
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset {{ $roleClasses }}">
                                    {{ str_replace('_', ' ', $roleName) }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $user->is_active ? 'bg-green-50 text-green-700 ring-green-200' : 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center justify-start gap-2">

                                    <a href="{{ route('users.edit', $user) }}"
                                        class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-primary/30 hover:bg-primary-muted hover:text-primary"
                                        title="Edit pengguna">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 16l-.8 4Z"/>
                                        </svg>
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.toggle-status', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm(this.dataset.confirmMessage)"
                                            data-confirm-message="{{ $statusConfirmMessage }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="rounded-lg border p-2 transition {{ $user->is_active ? 'border-amber-200 text-amber-600 hover:bg-amber-50' : 'border-green-200 text-green-600 hover:bg-green-50' }}"
                                                title="{{ $user->is_active ? 'Nonaktifkan pengguna' : 'Aktifkan pengguna' }}">
                                                @if ($user->is_active)
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.4 5.6a9 9 0 1 0 0 12.8M12 3v9"/>
                                                    </svg>
                                                @else
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5.6 5.6a9 9 0 1 1 0 12.8M12 3v9"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        </form>
                                    @endif

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                                                title="Hapus pengguna">
                                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100">
                                    <svg class="size-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="8" stroke-width="1.8"/>
                                        <path stroke-linecap="round" stroke-width="1.8" d="m21 21-4.3-4.3"/>
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-slate-700">
                                    Pengguna tidak ditemukan
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Coba gunakan kata kunci atau filter yang berbeda.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $users->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
