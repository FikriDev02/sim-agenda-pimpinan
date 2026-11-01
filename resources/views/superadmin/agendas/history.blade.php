@extends('layouts.app')

@section('title', 'Riwayat & Arsip Agenda')
@section('page-title', 'Riwayat & Arsip Agenda')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Riwayat & Arsip Agenda</h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar agenda pimpinan yang telah selesai dilaksanakan atau dibatalkan.
            </p>
        </div>

        <a href="{{ route('agendas.history.print') }}" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2m-12-3h12v7H6v-7Z"/>
            </svg>
            Cetak Laporan
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-slate-100 text-xs text-slate-500">
                    <tr>
                        <th class="w-12 px-5 py-3 text-center font-semibold">No</th>
                        <th class="w-44 px-5 py-3 font-semibold">Tanggal Pelaksanaan</th>
                        <th class="px-5 py-3 font-semibold">Judul Agenda</th>
                        <th class="w-56 px-5 py-3 font-semibold">Lokasi</th>
                        <th class="w-40 px-5 py-3 text-center font-semibold">Status Pelaksanaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($riwayatList as $agenda)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-4 text-center text-slate-500">
                                {{ $loop->iteration + ($riwayatList->currentPage() - 1) * $riwayatList->perPage() }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $agenda->agenda_date->format('d M Y') }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ substr($agenda->start_time, 0, 5) }}–{{ substr($agenda->end_time, 0, 5) }} WITA
                                </p>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-700">{{ $agenda->title }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $agenda->location }}</td>
                            <td class="px-5 py-4 text-center">
                                <span @class([
                                    'inline-flex rounded-md px-2.5 py-1 text-xs font-semibold',
                                    'bg-green-100 text-green-800' => $agenda->execution_status === 'selesai',
                                    'bg-red-100 text-red-800' => $agenda->execution_status === 'dibatalkan',
                                ])>
                                    {{ $agenda->execution_status === 'selesai' ? 'Selesai Terlaksana' : 'Dibatalkan' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-9 text-center text-sm text-slate-400">
                                Belum ada arsip riwayat agenda kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayatList->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $riwayatList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
