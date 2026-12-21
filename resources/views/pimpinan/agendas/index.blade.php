@extends('layouts.app')

@section('title', 'Jadwal Pimpinan')
@section('page-title', 'Jadwal Pimpinan')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <h2 class="text-xl font-bold text-slate-900">Jadwal Pimpinan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Lihat agenda yang telah disetujui dan status pelaksanaannya.
            </p>
        </div>

        {{-- Flash Message --}}
        @if (session('success'))
            <div
                class="flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <svg class="mt-0.5 size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            {{-- Filter --}}
            <form class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:flex-wrap sm:p-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul agenda..."
                    class="flex-1 rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10">

                <input type="date" name="from" value="{{ request('from') }}" aria-label="Dari tanggal"
                    class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">

                <input type="date" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal"
                    class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">

                <select name="status"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                    <option value="">Semua Status</option>
                    @foreach (['terjadwal', 'selesai', 'dibatalkan'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                    Filter
                </button>
            </form>

            {{-- Table Header --}}
            <div class="px-4 py-4 sm:px-5">
                <h3 class="text-sm font-semibold text-slate-900">Daftar Jadwal</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Menampilkan {{ $agendas->firstItem() ?? 0 }}–{{ $agendas->lastItem() ?? 0 }}
                    dari {{ $agendas->total() }} agenda
                </p>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-y border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Agenda</th>
                            <th class="px-5 py-3 font-semibold">Pimpinan</th>
                            <th class="px-5 py-3 font-semibold">Instansi/Lembaga</th>
                            <th class="px-5 py-3 font-semibold">Tanggal & Waktu</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($agendas as $agenda)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">{{ $agenda->title }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $agenda->request->meetingType->name }} · {{ $agenda->location }}
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                    {{ $agenda->leader->name }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                    {{ $agenda->request?->institution ?: '-' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                    {{ $agenda->agenda_date->format('d M Y') }}
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ substr($agenda->start_time, 0, 5) }}–{{ substr($agenda->end_time, 0, 5) }} WITA
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span
                                        class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                                        {{ ucfirst($agenda->execution_status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <a href="{{ route('agendas.show', $agenda) }}"
                                        class="text-sm font-semibold text-primary hover:underline">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">
                                    Belum ada agenda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($agendas->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $agendas->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
