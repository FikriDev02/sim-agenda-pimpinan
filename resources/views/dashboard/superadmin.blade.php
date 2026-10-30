
@extends('layouts.app')

@section('title', 'Dashboard Superadmin')
@section('page-title', 'Dashboard Superadmin')

@section('content')

    {{-- Header Dashboard --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                Dashboard Superadmin
            </h1>

            <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-500">
                Pantau aktivitas sistem, permohonan agenda pimpinan, serta kelola akun pengguna Universitas Muhammadiyah Kendari.
            </p>
        </div>

        <div class="flex items-center gap-2 text-sm text-slate-500">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.8"
                class="size-4">
                <rect x="3" y="4" width="18" height="17" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- Statistik Baris Pertama --}}
    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        {{-- Menunggu Verifikasi --}}
        <div class="flex min-h-32 flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    Menunggu Verifikasi
                </span>

                <span class="rounded-md bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">
                    Perlu Verifikasi
                </span>
            </div>

            <p class="mt-4 text-3xl font-bold leading-none text-slate-900">
                {{ number_format($stats['menungguVerifikasi']) }}
            </p>
        </div>

        {{-- Agenda Hari Ini --}}
        <div class="flex min-h-32 flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    Agenda Hari Ini
                </span>

                <span class="rounded-md bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-800">
                    Terjadwal
                </span>
            </div>

            <p class="mt-4 text-3xl font-bold leading-none text-slate-900">
                {{ number_format($stats['agendaHariIni']) }}
            </p>
        </div>

        {{-- Agenda Disetujui --}}
        <div class="flex min-h-32 flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    Agenda Disetujui
                </span>

                <span class="rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                    Bulan Ini
                </span>
            </div>

            <p class="mt-4 text-3xl font-bold leading-none text-slate-900">
                {{ number_format($stats['agendaDisetujui']) }}
            </p>
        </div>

    </div>

    {{-- Statistik Baris Kedua --}}
    <div class="mb-7 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

        {{-- Agenda Ditolak --}}
        <div class="flex min-h-32 flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    Agenda Ditolak
                </span>

                <span class="rounded-md bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                    Ditolak
                </span>
            </div>

            <p class="mt-4 text-3xl font-bold leading-none text-slate-900">
                {{ number_format($stats['agendaDitolak']) }}
            </p>
        </div>

        {{-- Agenda Selesai --}}
        <div class="flex min-h-32 flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    Agenda Selesai
                </span>

                <span class="rounded-md bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-800">
                    Selesai
                </span>
            </div>

            <p class="mt-4 text-3xl font-bold leading-none text-slate-900">
                {{ number_format($stats['agendaSelesai']) }}
            </p>
        </div>

    </div>

    {{-- Ringkasan Pengguna --}}
    <div class="mb-7 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-5">
            <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                Manajemen Pengguna
            </span>

            <h2 class="mt-1 text-base font-bold text-slate-900">
                Ringkasan Akun Pengguna
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Informasi jumlah akun berdasarkan hak akses dalam sistem.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Pengguna --}}
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-sm font-medium text-slate-500">
                    Total Pengguna
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ number_format($stats['totalUsers']) }}
                </p>
            </div>

            {{-- Pemohon --}}
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-sm font-medium text-slate-500">
                    Pemohon
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ number_format($stats['totalPemohon']) }}
                </p>
            </div>

            {{-- Staf --}}
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-sm font-medium text-slate-500">
                    Staf Pimpinan
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ number_format($stats['totalStaff']) }}
                </p>
            </div>

            {{-- Pimpinan --}}
            <div class="rounded-lg border border-slate-200 p-4">
                <p class="text-sm font-medium text-slate-500">
                    Pimpinan
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ number_format($stats['totalPimpinan']) }}
                </p>
            </div>

        </div>
    </div>

    {{-- Tabel Permohonan Agenda --}}
    <div class="mb-7 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-start">
            <div>
                <span class="text-xs font-bold uppercase tracking-wide text-slate-500">
                    Agenda Masuk Terbaru
                </span>

                <h2 class="mt-1 text-base font-bold text-slate-900">
                    Daftar Permohonan Agenda
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Menampilkan permohonan agenda yang terakhir diterima sistem.
                </p>
            </div>

            <span class="w-fit rounded-md border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600">
                {{ $recentRequests->count() }} permohonan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="border-b border-slate-100 bg-slate-50">
                    <tr class="text-xs font-semibold text-slate-500">
                        <th class="whitespace-nowrap px-5 py-3 text-center">No</th>
                        <th class="whitespace-nowrap px-5 py-3">Nama Pemohon</th>
                        <th class="whitespace-nowrap px-5 py-3">Pimpinan Tujuan</th>
                        <th class="whitespace-nowrap px-5 py-3">Tanggal</th>
                        <th class="whitespace-nowrap px-5 py-3 text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($recentRequests as $index => $item)
                        <tr class="transition-colors hover:bg-slate-50">

                            <td class="px-5 py-4 text-center text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->applicant_name ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->leader_name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $item->agenda_date
                                        ? \Carbon\Carbon::parse($item->agenda_date)->translatedFormat('d M Y')
                                        : '-' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $item->start_time ? substr($item->start_time, 0, 5) : '--:--' }}
                                    -
                                    {{ $item->end_time ? substr($item->end_time, 0, 5) : '--:--' }}
                                    WITA
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @switch($item->status)

                                    @case('menunggu_verifikasi_staff')
                                        <span class="inline-flex rounded-md bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">
                                            Menunggu Verifikasi
                                        </span>
                                        @break

                                    @case('menunggu_persetujuan_pimpinan')
                                        <span class="inline-flex rounded-md bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-800">
                                            Diteruskan
                                        </span>
                                        @break

                                    @case('disetujui')
                                        <span class="inline-flex rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                                            Disetujui
                                        </span>
                                        @break

                                    @case('ditolak_staff')
                                    @case('ditolak_pimpinan')
                                        <span class="inline-flex rounded-md bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                            Ditolak
                                        </span>
                                        @break

                                    @default
                                        <span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                            {{ $item->status }}
                                        </span>

                                @endswitch
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-sm font-medium text-slate-700">
                                    Belum ada permohonan agenda
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Permohonan yang masuk akan ditampilkan di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
    </div>

@endsection
