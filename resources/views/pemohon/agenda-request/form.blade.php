@extends('layouts.app')

@section('title', $agendaRequest ? 'Ubah Permohonan Agenda' : 'Ajukan Agenda')
@section('page-title', $agendaRequest ? 'Ubah Permohonan Agenda' : 'Ajukan Agenda')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('agenda-requests.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-primary">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Permohonan Agenda
            </a>

            <h2 class="mt-4 text-xl font-bold text-slate-900">
                {{ $agendaRequest ? 'Ubah Permohonan Agenda' : 'Ajukan Agenda' }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Lengkapi informasi kegiatan dan jadwal pimpinan yang dituju.
            </p>
        </div>

        {{-- Form --}}
        <form method="POST"
            action="{{ $agendaRequest ? route('agenda-requests.update', $agendaRequest) : route('agenda-requests.store') }}"
            class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @if ($agendaRequest)
                @method('PUT')
            @endif

            @error('agenda')
                <div class="mx-5 mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 sm:mx-6">
                    {{ $message }}
                </div>
            @enderror
            <div class="space-y-5 p-5 sm:p-6">
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-700">
                        Judul Agenda <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title', $agendaRequest?->title) }}"
                        placeholder="Masukkan judul atau topik agenda" required maxlength="255"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10 @error('title') border-red-400 @enderror">
                    @error('title')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">
                            Nomor HP <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone"
                            value="{{ old('phone', $agendaRequest?->phone) }}" placeholder="Contoh: 081234567890" required
                            maxlength="30" autocomplete="tel"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10 @error('phone') border-red-400 @enderror">
                        @error('phone')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="institution" class="mb-2 block text-sm font-medium text-slate-700">
                            Instansi/Lembaga <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="institution" name="institution"
                            value="{{ old('institution', $agendaRequest?->institution) }}"
                            placeholder="Masukkan nama instansi atau lembaga" required maxlength="255"
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10 @error('institution') border-red-400 @enderror">
                        @error('institution')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>



                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="meeting_type_id" class="mb-2 block text-sm font-medium text-slate-700">
                            Jenis Pertemuan <span class="text-red-500">*</span>
                        </label>
                        <select id="meeting_type_id" name="meeting_type_id" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 @error('meeting_type_id') border-red-400 @enderror">
                            <option value="">Pilih jenis pertemuan</option>
                            @foreach ($meetingTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('meeting_type_id', $agendaRequest?->meeting_type_id) == $type->id)>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('meeting_type_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="leader_id" class="mb-2 block text-sm font-medium text-slate-700">
                            Pimpinan Tujuan <span class="text-red-500">*</span>
                        </label>
                        <select id="leader_id" name="leader_id" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 @error('leader_id') border-red-400 @enderror">
                            <option value="">Pilih pimpinan</option>
                            @foreach ($leaders as $leader)
                                <option value="{{ $leader->id }}" @selected(old('leader_id', $agendaRequest?->leader_id) == $leader->id)>
                                    {{ $leader->name }} — {{ $leader->position }}
                                </option>
                            @endforeach
                        </select>
                        @error('leader_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="agenda_date" class="mb-2 block text-sm font-medium text-slate-700">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="agenda_date" name="agenda_date"
                            value="{{ old('agenda_date', $agendaRequest?->agenda_date?->format('Y-m-d')) }}"
                            min="{{ today()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 @error('agenda_date') border-red-400 @enderror">
                        @error('agenda_date')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @php
                        $timeOptions = [];
                        for ($minutes = 7 * 60; $minutes <= 20 * 60; $minutes += 15) {
                            $timeOptions[] = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
                        }
                    @endphp

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="start_time" class="mb-2 block text-sm font-medium text-slate-700">
                                Waktu Mulai <span class="text-red-500">*</span>
                            </label>
                            <select id="start_time" name="start_time" required
                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 @error('start_time') border-red-400 @enderror">
                                <option value="">Pilih waktu</option>
                                @foreach ($timeOptions as $time)
                                    <option value="{{ $time }}" @selected(old('start_time', $agendaRequest ? substr($agendaRequest->start_time, 0, 5) : '') === $time)>{{ $time }}
                                    </option>
                                @endforeach
                            </select>
                            @error('start_time')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="end_time" class="mb-2 block text-sm font-medium text-slate-700">
                                Waktu Selesai <span class="text-red-500">*</span>
                            </label>
                            <select id="end_time" name="end_time" required
                                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 @error('end_time') border-red-400 @enderror">
                                <option value="">Pilih waktu</option>
                                @foreach ($timeOptions as $time)
                                    <option value="{{ $time }}" @selected(old('end_time', $agendaRequest ? substr($agendaRequest->end_time, 0, 5) : '') === $time)>{{ $time }}
                                    </option>
                                @endforeach
                            </select>
                            @error('end_time')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <p class="text-xs text-slate-500">Waktu menggunakan format 24 jam dan tersedia dari pukul 07:00 sampai
                        20:00.</p>
                </div>

                <div>
                    <label for="purpose" class="mb-2 block text-sm font-medium text-slate-700">
                        Tujuan Agenda <span class="text-red-500">*</span>
                    </label>
                    <textarea id="purpose" name="purpose" rows="3" required placeholder="Jelaskan tujuan pelaksanaan agenda"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10 @error('purpose') border-red-400 @enderror">{{ old('purpose', $agendaRequest?->purpose) }}</textarea>
                    @error('purpose')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-700">
                        Deskripsi
                    </label>
                    <textarea id="description" name="description" rows="3"
                        placeholder="Tambahkan keterangan kegiatan jika diperlukan"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-primary focus:ring-2 focus:ring-primary/10 @error('description') border-red-400 @enderror">{{ old('description', $agendaRequest?->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div
                class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:flex-row sm:px-6">
                <a href="{{ route('agenda-requests.index') }}"
                    class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                    {{ $agendaRequest ? 'Simpan Perubahan' : 'Ajukan Permohonan' }}
                </button>
            </div>
        </form>
    </div>
@endsection
