@extends('layouts.app')

@section('title', $dashboard['title'])
@section('page-title', $dashboard['title'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $dashboard['title'] }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $dashboard['description'] }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route($dashboard['primaryRoute']) }}" class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                {{ $dashboard['primaryLabel'] }}
            </a>
            <a href="{{ route($dashboard['secondaryRoute']) }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                {{ $dashboard['secondaryLabel'] }}
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div @class([
                    'inline-flex rounded-md px-2.5 py-1 text-xs font-semibold',
                    'bg-amber-100 text-amber-800' => $stat['tone'] === 'amber',
                    'bg-sky-100 text-sky-800' => $stat['tone'] === 'sky',
                    'bg-indigo-100 text-indigo-800' => $stat['tone'] === 'indigo',
                    'bg-green-100 text-green-800' => $stat['tone'] === 'green',
                    'bg-red-100 text-red-800' => $stat['tone'] === 'red',
                ])>
                    {{ $stat['label'] }}
                </div>
                <p class="mt-4 text-3xl font-bold leading-none text-slate-900">{{ number_format($stat['value']) }}</p>
            </div>
        @endforeach
    </div>

    @if ($role === 'staff_pimpinan')
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Permohonan Menunggu Verifikasi</h3>
                    <p class="mt-1 text-xs text-slate-500">Permohonan terbaru yang memerlukan tindak lanjut.</p>
                </div>
                <a href="{{ route('agenda-requests.inbox') }}" class="text-sm font-semibold text-primary hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingRequests as $request)
                    <a href="{{ route('agenda-requests.inbox.show', $request) }}" class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-slate-50">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $request->title }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $request->applicant->name }} · {{ $request->agenda_date->format('d M Y') }}</p>
                        </div>
                        <span class="shrink-0 text-sm font-semibold text-primary">Detail</span>
                    </a>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada permohonan yang menunggu verifikasi.</p>
                @endforelse
            </div>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Agenda Mendatang</h3>
                <p class="mt-1 text-xs text-slate-500">Jadwal agenda terdekat yang telah disetujui.</p>
            </div>
            @if ($role !== 'pemohon')
                <a href="{{ route('agendas.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat jadwal</a>
            @endif
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($upcoming as $agenda)
                <div class="flex items-center justify-between gap-4 px-5 py-4">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $agenda->title }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $agenda->location }}</p>
                    </div>
                    <div class="shrink-0 text-right text-sm text-slate-600">
                        <p class="font-semibold">{{ $agenda->agenda_date->format('d M Y') }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ substr($agenda->start_time, 0, 5) }}–{{ substr($agenda->end_time, 0, 5) }} WITA</p>
                    </div>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-500">Belum ada agenda mendatang.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
