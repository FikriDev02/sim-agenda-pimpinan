
@extends('layouts.app')

@section('title', 'Master Pimpinan')
@section('page-title', 'Master Pimpinan')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">
                Master Pimpinan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola data Pimpinan dan jabatan di lingkungan UMK.
            </p>
        </div>

        <a
            href="{{ route('master-pimpinan.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
        >
            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 5v14m-7-7h14" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Tambah Pimpinan
        </a>
    </div>

    {{-- Flash Message --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Total Pimpinan</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Aktif</p>
            <p class="mt-2 text-2xl font-semibold text-green-600">{{ $stats['active'] }}</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Nonaktif</p>
            <p class="mt-2 text-2xl font-semibold text-slate-500">{{ $stats['inactive'] }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4">
    <form method="GET" action="{{ route('master-pimpinan.index') }}">
        <div class="flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <svg
                    class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <circle cx="11" cy="11" r="7" stroke-width="2"/>
                    <path d="m16 16 4 4" stroke-width="2" stroke-linecap="round"/>
                </svg>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau jabatan..."
                    class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
            </div>

            <select
                name="status"
                class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10"
            >
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>
                    Aktif
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Tidak Aktif
                </option>
            </select>

            <button
                type="submit"
                class="rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-hover"
            >
                Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a
                    href="{{ route('master-pimpinan.index') }}"
                    class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No.</th>
                        <th class="px-6 py-4 font-semibold">Nama Pimpinan</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Jabatan</th>
                        <th class="px-6 py-4 font-semibold">Status Akun</th>
                        <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($pimpinans as $index => $pimpinan)
                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-6 py-4 text-slate-500">
                                {{ $pimpinans->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-slate-900">
                                    {{ $pimpinan->user->name }}
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $pimpinan->user->email }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $pimpinan->position }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($pimpinan->user->is_active)
                                    <span class="inline-flex rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a
                                        href="{{ route('master-pimpinan.edit', $pimpinan->id) }}"
                                        class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-100"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('master-pimpinan.destroy', $pimpinan->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data Pimpinan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="mb-3 flex size-12 items-center justify-center rounded-full bg-slate-100">
                                        <svg class="size-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                    </div>

                                    <p class="font-medium text-slate-700">
                                        Belum ada data Pimpinan
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Tambahkan akun Pimpinan melalui tombol Tambah Pimpinan.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($pimpinans->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $pimpinans->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
