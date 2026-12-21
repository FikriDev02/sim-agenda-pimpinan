@extends('layouts.app')

@php
    $isApplicant =
        auth()->user()->can('agenda_requests.own.view') &&
        !auth()->user()->can('agenda_requests.inbox.view') &&
        !auth()->user()->can('agenda_requests.approval.view');
    $isApproval = request()->routeIs('agenda-requests.approvals');
    $pageTitle = $isApplicant ? 'Status Permintaan Pertemuan' : ($isInbox ? 'Agenda Masuk' : 'Persetujuan Agenda');
    $statusMeta = [
        'menunggu_verifikasi_staff' => ['Menunggu Verifikasi Staf', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'menunggu_persetujuan_pimpinan' => ['Menunggu Persetujuan Pimpinan', 'bg-sky-50 text-sky-700 ring-sky-200'],
        'disetujui' => ['Disetujui Pimpinan', 'bg-green-50 text-green-700 ring-green-200'],
        'ditolak_staff' => ['Ditolak Staf', 'bg-red-50 text-red-700 ring-red-200'],
        'ditolak_pimpinan' => ['Ditolak Pimpinan', 'bg-red-50 text-red-700 ring-red-200'],
    ];
@endphp

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $pageTitle }}</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $isApplicant ? 'Pantau status verifikasi dan tindak lanjut dari seluruh pengajuan agenda Anda.' : 'Kelola permohonan agenda sesuai kewenangan Anda.' }}
                </p>
            </div>
            @if ($isInbox)
                <div class="flex flex-wrap items-center gap-3">

                    <form method="GET" action="{{ route('agenda-requests.inbox') }}"
                        class="flex flex-wrap items-center gap-2">

                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <input type="hidden" name="status" value="{{ request('status') }}">

                        <label for="month-header" class="text-sm font-medium text-slate-600">
                            Filter bulan
                        </label>

                        <input type="month" id="month-header" name="month" value="{{ request('month') }}"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">

                        <button type="submit"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Terapkan
                        </button>

                        @if (request()->filled('month'))
                            <a href="{{ route('agenda-requests.inbox', request()->except(['month', 'page'])) }}"
                                class="text-sm font-semibold text-slate-500">
                                Reset
                            </a>
                        @endif

                    </form>

                    <a href="{{ route('agenda-requests.inbox.print', request()->only(['search', 'status', 'month'])) }}"
                        target="_blank"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                        Cetak Agenda Masuk
                    </a>
                </div>
            @elseif ($isApplicant)
                <a href="{{ route('agenda-requests.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14" />
                    </svg>
                    Ajukan Agenda
                </a>
            @endif
        </div>

        @if (session('success'))
            <div
                class="flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}
            </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <form method="GET" action="{{ url()->current() }}"
                class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:p-5">

                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="2" />
                        <path stroke-linecap="round" stroke-width="2" d="m21 21-4.3-4.3" />
                    </svg>

                    <input name="search" value="{{ request('search') }}"
                        placeholder="{{ $isApplicant ? 'Cari judul agenda...' : 'Cari judul atau instansi/lembaga...' }}"
                        class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10">
                </div>

                <select name="status"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">

                    <option value="">Semua Status</option>

                    @foreach ($statusMeta as $value => [$label])
                        <option value="{{ $value }}" @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>


                @if ($isInbox)
                    <input type="hidden" name="month" value="{{ request('month') }}">
                @endif


                <button type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Terapkan
                </button>

                {{-- @if ($isInbox && request()->filled('month'))
                    <a href="{{ route('agenda-requests.inbox', request()->except(['month', 'page'])) }}"
                        class="text-sm font-semibold text-slate-500 hover:text-primary">
                        Reset
                    </a>
                @endif --}}

            </form>


            <div class="flex items-center justify-between px-4 py-4 sm:px-5">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Daftar Permohonan</h3>
                    <p class="mt-1 text-xs text-slate-500">Menampilkan
                        {{ $requests->firstItem() ?? 0 }}–{{ $requests->lastItem() ?? 0 }} dari {{ $requests->total() }}
                        permohonan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-y border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            @if ($isInbox)
                                <th class="px-5 py-3 font-semibold">Instansi/Lembaga</th>
                                <th class="px-5 py-3 font-semibold">Pimpinan Tujuan</th>
                                <th class="px-5 py-3 font-semibold">Agenda</th>
                            @else
                                <th class="px-5 py-3 font-semibold">Agenda</th>
                                @unless ($isApplicant)
                                    <th class="px-5 py-3 font-semibold">Pemohon</th>
                                @endunless
                                <th class="px-5 py-3 font-semibold">Pimpinan Tujuan</th>
                                <th class="px-5 py-3 font-semibold">Jadwal Usulan</th>
                            @endif
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $item)
                            @php([$statusLabel, $statusClass] = $statusMeta[$item->status])
                            <tr class="transition hover:bg-slate-50/70">
                                @if ($isInbox)
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->institution ?: '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">
                                        {{ $item->leader->name }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">{{ $item->title }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $item->meetingType->name }}</p>
                                    </td>
                                @else
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">{{ $item->title }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $item->meetingType->name }} ·
                                            {{ $item->location }}</p>
                                    </td>
                                    @unless ($isApplicant)
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->applicant->name }}
                                        </td>
                                    @endunless
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">
                                        {{ $item->leader->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        {{ $item->agenda_date->format('d M Y') }}<p class="mt-0.5 text-xs text-slate-500">
                                            {{ substr($item->start_time, 0, 5) }}–{{ substr($item->end_time, 0, 5) }} WITA
                                        </p>
                                    </td>
                                @endif
                                <td class="px-5 py-4"><span
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClass }}">{{ $statusLabel }}</span>
                                    @if ($item->rejection_reason)
                                        <p class="mt-1 max-w-52 text-xs text-red-600">{{ $item->rejection_reason }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-3">
                                        @if ($isApplicant)
                                            <a href="{{ route('agenda-requests.show', $item) }}"
                                                class="text-sm font-semibold text-primary hover:underline">Detail</a>
                                            @if (in_array($item->status, ['menunggu_verifikasi_staff', 'menunggu_persetujuan_pimpinan'], true))
                                                <a href="{{ route('agenda-requests.edit', $item) }}"
                                                    class="text-sm font-semibold text-slate-600 hover:text-primary">Ubah</a>
                                                <form method="POST"
                                                    action="{{ route('agenda-requests.destroy', $item) }}"
                                                    onsubmit="return confirm('Hapus permohonan ini?')">@csrf
                                                    @method('DELETE')<button
                                                        class="text-sm font-semibold text-red-600 hover:underline">Hapus</button>
                                                </form>
                                            @endif
                                        @endif
                                        @if ($isInbox)
                                            <a href="{{ route('agenda-requests.inbox.show', $item) }}"
                                                class="text-sm font-semibold text-primary hover:underline">Detail</a>
                                        @endif
                                        @if ($isApproval && $item->status === 'menunggu_persetujuan_pimpinan')
                                            <form method="POST" action="{{ route('agenda-requests.approve', $item) }}">
                                                @csrf<button
                                                    class="text-sm font-semibold text-green-700 hover:underline">Setujui</button>
                                            </form>
                                            <form method="POST"
                                                action="{{ route('agenda-requests.reject-leader', $item) }}"
                                                class="flex items-center gap-2">@csrf<input required
                                                    name="rejection_reason" placeholder="Alasan penolakan"
                                                    class="w-36 rounded-lg border border-slate-200 px-2 py-1.5 text-xs"><button
                                                    class="text-sm font-semibold text-red-600 hover:underline">Tolak</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isApplicant || $isInbox ? 5 : 6 }}"
                                    class="px-5 py-12 text-center text-sm text-slate-500">Belum ada permohonan agenda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($requests->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
@endsection
