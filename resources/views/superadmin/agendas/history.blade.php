@extends('layouts.app')

@section('title', 'Riwayat & Arsip Agenda')
@section('page-title', 'Riwayat & Arsip Agenda')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-900">
                Riwayat & Arsip Agenda
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Daftar agenda pimpinan yang telah selesai dilaksanakan atau dibatalkan.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('agendas.history') }}" class="flex flex-wrap items-center gap-2">
                <label for="month" class="text-sm font-medium text-slate-600">Filter bulan</label>
                <input type="month" id="month" name="month" value="{{ request('month') }}"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                <button class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Terapkan</button>
                @if (request('month'))
                    <a href="{{ route('agendas.history') }}" class="text-sm font-semibold text-slate-500 hover:text-primary">Reset</a>
                @endif
            </form>
            @can('agendas.history.print')
                <a
                    href="{{ route('agendas.history.print', request()->only('month')) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover"
                >
                    <i data-lucide="printer" class="size-4"></i>
                    <span>Cetak Laporan</span>
                </a>
            @endcan
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-max text-left text-sm">
                <thead class="border-b border-slate-100 bg-slate-50/70 text-xs text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3 text-center font-semibold">
                            No
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 font-semibold">
                            Tanggal Pelaksanaan
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Judul Agenda
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Instansi/Lembaga
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Lokasi
                        </th>

                        <th class="whitespace-nowrap px-5 py-3 text-center font-semibold">
                            Status Pelaksanaan
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($riwayatList as $agenda)
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 text-center text-slate-500">
                                {{ $loop->iteration + ($riwayatList->currentPage() - 1) * $riwayatList->perPage() }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-900">
                                    {{ $agenda->agenda_date->format('d M Y') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ substr($agenda->start_time, 0, 5) }}–{{ substr($agenda->end_time, 0, 5) }} WITA
                                </p>
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                {{ $agenda->title }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $agenda->request?->institution ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $agenda->location }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <span @class([
                                    'inline-flex rounded-md px-2.5 py-1 text-xs font-semibold',
                                    'bg-green-100 text-green-800' => $agenda->execution_status === 'selesai',
                                    'bg-red-100 text-red-800' => $agenda->execution_status === 'dibatalkan',
                                ])>
                                    {{ $agenda->execution_status === 'selesai' ? 'Selesai' : 'Dibatalkan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i data-lucide="archive" class="size-6"></i>
                                    </div>

                                    <div>
                                        <p class="text-sm font-medium text-slate-700">
                                            Belum ada riwayat agenda
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Agenda yang selesai atau dibatalkan akan ditampilkan di sini.
                                        </p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($riwayatList->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $riwayatList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
