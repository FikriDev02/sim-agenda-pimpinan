
@extends('layouts.app')

@section('title', 'Tambah Jenis Pertemuan')
@section('page-title', 'Tambah Jenis Pertemuan')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('meeting-types.index') }}"
            class="text-sm text-slate-500 hover:text-primary">
            ← Kembali ke Jenis Pertemuan
        </a>

        <h2 class="mt-3 text-xl font-semibold text-slate-900">
            Tambah Jenis Pertemuan
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Tambahkan jenis pertemuan yang dapat dipilih pemohon.
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('meeting-types.store') }}" method="POST"
        class="space-y-5 rounded-xl border border-slate-200 bg-white p-6">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                Nama Jenis Pertemuan
            </label>

            <input type="text" name="name" id="name"
                value="{{ old('name') }}" required maxlength="255"
                placeholder="Contoh: Rapat Koordinasi"
                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">

            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">
                Deskripsi
                <span class="font-normal text-slate-400">(Opsional)</span>
            </label>

            <textarea name="description" id="description" rows="4"
                maxlength="2000"
                placeholder="Tuliskan keterangan jenis pertemuan..."
                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">{{ old('description') }}</textarea>

            @error('description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('meeting-types.index') }}"
                class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                class="rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-hover">
                Simpan Jenis Pertemuan
            </button>
        </div>
    </form>
</div>
@endsection
