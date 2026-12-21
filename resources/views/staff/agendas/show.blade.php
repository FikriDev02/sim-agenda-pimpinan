@extends('layouts.app')

@section('title', 'Detail Agenda')
@section('page-title', 'Detail Agenda')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('agendas.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-primary">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Jadwal Pimpinan
            </a>

            <h2 class="mt-4 text-xl font-bold text-slate-900">Detail Agenda</h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi agenda dan status pelaksanaan kegiatan.
            </p>
        </div>

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Information --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                <h3 class="text-sm font-semibold text-slate-900">Informasi Agenda</h3>
            </div>

            <dl class="grid gap-x-8 gap-y-5 p-5 text-sm sm:grid-cols-[9rem_1fr] sm:p-6">
                <dt class="font-medium text-slate-500">Judul Agenda</dt>
                <dd class="font-semibold text-slate-800">{{ $agenda->title }}</dd>

                <dt class="font-medium text-slate-500">Status</dt>
                <dd class="font-semibold text-slate-800">{{ ucfirst($agenda->execution_status) }}</dd>

                <dt class="font-medium text-slate-500">Pimpinan</dt>
                <dd class="text-slate-700">{{ $agenda->leader->name }}</dd>

                <dt class="font-medium text-slate-500">Instansi/Lembaga</dt>
                <dd class="text-slate-700">{{ $agenda->request?->institution ?: '-' }}</dd>

                <dt class="font-medium text-slate-500">Jenis Pertemuan</dt>
                <dd class="text-slate-700">{{ $agenda->request->meetingType->name }}</dd>

                <dt class="font-medium text-slate-500">Lokasi</dt>
                <dd class="text-slate-700">{{ $agenda->location }}</dd>

                <dt class="font-medium text-slate-500">Jadwal</dt>
                <dd class="text-slate-700">
                    {{ $agenda->agenda_date->format('d M Y') }},
                    {{ substr($agenda->start_time, 0, 5) }}–{{ substr($agenda->end_time, 0, 5) }} WITA
                </dd>

                <dt class="font-medium text-slate-500">Tujuan</dt>
                <dd class="whitespace-pre-line text-slate-700">{{ $agenda->request->purpose }}</dd>
            </dl>
        </div>

        @can('agendas.edit')
            @if ($agenda->execution_status === 'terjadwal')
                {{-- Update Agenda --}}
                <form method="POST" action="{{ route('agendas.update', $agenda) }}"
                    class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5 p-5 sm:p-6">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Perbarui Agenda</h3>
                            <p class="mt-1 text-xs text-slate-500">Ubah jadwal atau lokasi agenda bila diperlukan.</p>
                        </div>

                        @php
                            $timeOptions = [];
                            for ($minutes = 7 * 60; $minutes <= 20 * 60; $minutes += 15) {
                                $timeOptions[] = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
                            }
                            $timeOptions = array_unique([
                                ...$timeOptions,
                                substr($agenda->start_time, 0, 5),
                                substr($agenda->end_time, 0, 5),
                            ]);
                            sort($timeOptions);
                        @endphp

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
                                    Judul Agenda <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="title" name="title" value="{{ $agenda->title }}" required
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            </div>

                            <div>
                                @php
                                    $currentLocationId = $locations->firstWhere('name', $agenda->location)?->id;
                                @endphp

                                <label for="location_id" class="mb-2 block text-sm font-medium text-slate-700">
                                    Lokasi <span class="text-red-500">*</span>
                                </label>

                                <select id="location_id" name="location_id" required
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 @error('location_id') border-red-400 @enderror">

                                    <option value="">Pilih lokasi</option>

                                    @forelse ($locations as $location)
                                        <option value="{{ $location->id }}" @selected((string) old('location_id', $currentLocationId) === (string) $location->id)>
                                            {{ $location->name }}
                                        </option>
                                    @empty
                                        <option value="" disabled>
                                            Belum ada lokasi aktif
                                        </option>
                                    @endforelse

                                </select>

                                @if (!$currentLocationId)
                                    <p class="mt-1.5 text-xs text-amber-600">
                                        Lokasi saat ini: {{ $agenda->location }}.
                                        Lokasi tersebut belum tersedia dalam daftar lokasi aktif.
                                    </p>
                                @endif

                                @error('location_id')
                                    <p class="mt-1.5 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label for="agenda_date" class="mb-2 block text-sm font-medium text-slate-700">
                                    Tanggal <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="agenda_date" name="agenda_date"
                                    value="{{ $agenda->agenda_date->format('Y-m-d') }}" min="{{ today()->format('Y-m-d') }}"
                                    required
                                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                            </div>

                            <div>
                                <label for="start_time" class="mb-2 block text-sm font-medium text-slate-700">
                                    Waktu Mulai <span class="text-red-500">*</span>
                                </label>
                                <select id="start_time" name="start_time" required
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                                    @foreach ($timeOptions as $time)
                                        <option value="{{ $time }}" @selected(substr($agenda->start_time, 0, 5) === $time)>{{ $time }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="end_time" class="mb-2 block text-sm font-medium text-slate-700">
                                    Waktu Selesai <span class="text-red-500">*</span>
                                </label>
                                <select id="end_time" name="end_time" required
                                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
                                    @foreach ($timeOptions as $time)
                                        <option value="{{ $time }}" @selected(substr($agenda->end_time, 0, 5) === $time)>{{ $time }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500">Waktu menggunakan format 24 jam dan tersedia dari pukul 07:00 sampai
                            20:00.</p>
                    </div>

                    <div class="border-t border-slate-200 bg-slate-50 px-5 py-4 sm:px-6">
                        <button type="submit"
                            class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            @endif
        @endcan

        @can('agendas.status')
            {{-- Execution Status --}}
            <div
                class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Status Pelaksanaan</h3>
                    <p class="mt-1 text-xs text-slate-500">Tandai agenda sebagai selesai atau dibatalkan.</p>
                </div>

                <div class="flex gap-3">
                    <form method="POST" action="{{ route('agendas.status', $agenda) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="selesai">
                        <button type="submit"
                            class="rounded-lg bg-green-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800">
                            Tandai Selesai
                        </button>
                    </form>

                    <form method="POST" action="{{ route('agendas.status', $agenda) }}"
                        onsubmit="return confirm('Batalkan agenda ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="dibatalkan">
                        <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                            Batalkan Agenda
                        </button>
                    </form>
                </div>
            </div>
        @endcan
    </div>
@endsection
