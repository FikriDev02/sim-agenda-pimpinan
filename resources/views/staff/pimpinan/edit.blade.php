
@extends('layouts.app')

@section('title', 'Edit Pimpinan')
@section('page-title', 'Edit Pimpinan')

@section('content')

<div class="mx-auto max-w-2xl space-y-6">

    {{-- Header --}}
    <div>
        <a
            href="{{ route('master-pimpinan.index') }}"
            class="mb-3 inline-flex items-center gap-2 text-sm text-slate-500 hover:text-primary"
        >
            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Kembali
        </a>

        <h1 class="text-xl font-bold text-slate-900">
            Edit Pimpinan
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Perbarui akun pengguna atau jabatan Pimpinan.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6">

        <form
            action="{{ route('master-pimpinan.update', $pimpinan->id) }}"
            method="POST"
            class="space-y-5"
        >
            @csrf
            @method('PUT')

            {{-- Current User --}}
            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">
                    Akun Saat Ini
                </p>

                <p class="mt-1 text-sm font-semibold text-slate-800">
                    {{ $pimpinan->user->name }}
                </p>

                <p class="text-xs text-slate-500">
                    {{ $pimpinan->user->email }}
                </p>
            </div>

            {{-- Pilih Pengguna --}}
            <div class="space-y-2">
                <label for="user_id" class="block text-sm font-medium text-slate-700">
                    Akun Pengguna
                    <span class="text-red-500">*</span>
                </label>

                <select
                    name="user_id"
                    id="user_id"
                    required
                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
                    <option value="">Pilih akun Pimpinan</option>

                    @foreach ($availableUsers as $user)
                        <option
                            value="{{ $user->id }}"
                            @selected(old('user_id', $pimpinan->user_id) == $user->id)
                        >
                            {{ $user->name }} — {{ $user->email }}
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jabatan --}}
            <div class="space-y-2">
                <label for="position" class="block text-sm font-medium text-slate-700">
                    Jabatan
                    <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="position"
                    id="position"
                    value="{{ old('position', $pimpinan->position) }}"
                    placeholder="Contoh: Rektor"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10"
                >

                @error('position')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

                <a
                    href="{{ route('master-pimpinan.index') }}"
                    class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
