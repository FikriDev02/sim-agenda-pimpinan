@extends('layouts.app')

@php
    $isInbox = request()->routeIs('agenda-requests.inbox.show');
    $isApproval = request()->routeIs('agenda-requests.approvals.show');
    $statusMeta = [
        'menunggu_verifikasi_staff' => ['Menunggu Verifikasi Staf', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'menunggu_persetujuan_pimpinan' => ['Menunggu Persetujuan Pimpinan', 'bg-sky-50 text-sky-700 ring-sky-200'],
        'disetujui' => ['Disetujui Pimpinan', 'bg-green-50 text-green-700 ring-green-200'],
        'ditolak_staff' => ['Ditolak Staf', 'bg-red-50 text-red-700 ring-red-200'],
        'ditolak_pimpinan' => ['Ditolak Pimpinan', 'bg-red-50 text-red-700 ring-red-200'],
    ];
    [$statusLabel, $statusClass] = $statusMeta[$agendaRequest->status];
@endphp

@section('title', $isInbox ? 'Detail Agenda Masuk' : 'Detail Persetujuan Agenda')
@section('page-title', $isInbox ? 'Detail Agenda Masuk' : 'Detail Persetujuan Agenda')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <a href="{{ $isInbox ? route('agenda-requests.inbox') : route('agenda-requests.approvals') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-primary">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6" />
                </svg>
                {{ $isInbox ? 'Kembali ke Agenda Masuk' : 'Kembali ke Persetujuan Agenda' }}
            </a>
            <h2 class="mt-4 text-xl font-bold text-slate-900">Detail Permohonan #{{ $agendaRequest->id }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $isInbox ? 'Periksa detail permohonan sebelum meneruskan atau menolaknya.' : 'Periksa detail permohonan sebelum memberikan keputusan.' }}
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                <h3 class="text-sm font-semibold text-slate-900">Informasi Permohonan</h3>
            </div>
            <dl class="grid gap-x-8 gap-y-5 p-5 text-sm sm:grid-cols-[10rem_1fr] sm:p-6">
                <dt class="font-medium text-slate-500">Judul Agenda</dt>
                <dd class="font-semibold text-slate-800">{{ $agendaRequest->title }}</dd>
                <dt class="font-medium text-slate-500">Nomor HP</dt>
                <dd class="text-slate-700">{{ $agendaRequest->phone ?: '-' }}</dd>
                <dt class="font-medium text-slate-500">Instansi/Lembaga</dt>
                <dd class="text-slate-700">{{ $agendaRequest->institution ?: '-' }}</dd>
                <dt class="font-medium text-slate-500">Pimpinan Tujuan</dt>
                <dd class="font-semibold text-slate-800">{{ $agendaRequest->leader->name }}</dd>
                <dt class="font-medium text-slate-500">Jenis Pertemuan</dt>
                <dd class="text-slate-700">{{ $agendaRequest->meetingType->name }}</dd>
                <dt class="font-medium text-slate-500">Tujuan Agenda</dt>
                <dd class="whitespace-pre-line text-slate-700">{{ $agendaRequest->purpose }}</dd>
                @if ($agendaRequest->description)
                    <dt class="font-medium text-slate-500">Deskripsi</dt>
                    <dd class="whitespace-pre-line text-slate-700">{{ $agendaRequest->description }}</dd>
                @endif
                <dt class="font-medium text-slate-500">Lokasi</dt>
                <dd class="text-slate-700">
                    {{ $agendaRequest->location ?: 'Belum ditentukan' }}
                </dd>
                <dt class="font-medium text-slate-500">Jadwal Diajukan</dt>
                <dd class="text-slate-700">{{ $agendaRequest->agenda_date->format('d M Y') }},
                    {{ substr($agendaRequest->start_time, 0, 5) }}–{{ substr($agendaRequest->end_time, 0, 5) }} WITA</dd>
                <dt class="font-medium text-slate-500">Status Saat Ini</dt>
                <dd><span
                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">{{ $statusLabel }}</span>
                </dd>
                @if ($agendaRequest->rejection_reason)
                    <dt class="font-medium text-slate-500">Alasan Penolakan</dt>
                    <dd class="rounded-lg bg-red-50 px-3 py-2 text-red-700">{{ $agendaRequest->rejection_reason }}</dd>
                @endif
            </dl>
        </div>

        @if ($isInbox && $agendaRequest->status === 'menunggu_verifikasi_staff')
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                    <h3 class="text-sm font-semibold text-slate-900">Tindakan Verifikasi</h3>
                    <p class="mt-1 text-xs text-slate-500">Pastikan jadwal dan lokasi tidak berbenturan sebelum meneruskan
                        permohonan.</p>
                </div>
                <div class="flex flex-col gap-4 p-5 sm:p-6">

                    <form method="POST" action="{{ route('agenda-requests.forward', $agendaRequest) }}" class="space-y-4">

                        @csrf

                        <div>
                            <label for="location_id" class="mb-2 block text-sm font-medium text-slate-700">
                                Lokasi Pertemuan <span class="text-red-500">*</span>
                            </label>

                            <select id="location_id" name="location_id" required
                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 @error('location_id') border-red-400 @enderror">

                                <option value="">Pilih lokasi pertemuan</option>

                                @forelse ($locations as $location)
                                    <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>
                                        {{ $location->name }}
                                    </option>
                                @empty
                                    <option value="" disabled>
                                        Belum ada lokasi aktif
                                    </option>
                                @endforelse

                            </select>

                            @error('location_id')
                                <p class="mt-1.5 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                            @error('agenda')
                                <p class="mt-1.5 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <button type="submit"
                            class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                            Teruskan ke Pimpinan
                        </button>

                    </form>

                    <form method="POST" action="{{ route('agenda-requests.reject-staff', $agendaRequest) }}"
                        class="space-y-3 border-t border-slate-100 pt-4">
                        @csrf
                        <label for="rejection_reason" class="block text-sm font-medium text-slate-700">Alasan Penolakan
                            <span class="text-red-500">*</span></label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                            placeholder="Jelaskan alasan permohonan tidak dapat diteruskan"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10"></textarea>
                        <button type="submit"
                            class="rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                            Tolak Permohonan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if ($isApproval && $agendaRequest->status === 'menunggu_persetujuan_pimpinan')
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                    <h3 class="text-sm font-semibold text-slate-900">Keputusan Pimpinan</h3>
                    <p class="mt-1 text-xs text-slate-500">Setujui permohonan untuk membuat jadwal agenda, atau tolak dengan
                        alasan yang jelas.</p>
                </div>
                <div class="flex flex-col gap-4 p-5 sm:p-6">
                    <form method="POST" action="{{ route('agenda-requests.approve', $agendaRequest) }}">
                        @csrf
                        <button type="submit"
                            class="rounded-lg bg-green-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800">
                            Setujui Permohonan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('agenda-requests.reject-leader', $agendaRequest) }}"
                        class="space-y-3 border-t border-slate-100 pt-4">
                        @csrf
                        <label for="rejection_reason" class="block text-sm font-medium text-slate-700">Alasan Penolakan
                            <span class="text-red-500">*</span></label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" required
                            placeholder="Jelaskan alasan permohonan tidak dapat disetujui"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10"></textarea>
                        <button type="submit"
                            class="rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                            Tolak Permohonan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                <h3 class="text-sm font-semibold text-slate-900">Kronologi & Catatan Status</h3>
            </div>
            <div class="space-y-3 p-5 sm:p-6">
                @forelse ($agendaRequest->statusHistories as $history)
                    <div class="rounded-lg border-l-4 border-primary bg-slate-50 p-4">
                        <div class="flex flex-col justify-between gap-1 sm:flex-row">
                            <p class="text-sm font-semibold text-slate-800">{{ $history->actor?->name ?? 'Sistem' }}</p>
                            <time class="text-xs text-slate-500">{{ $history->created_at?->format('d M Y, H:i') ?? '-' }}
                                WITA</time>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ $history->notes }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada catatan aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
