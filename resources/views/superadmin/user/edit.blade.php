
@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('users.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-primary">
            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke Manajemen Pengguna
        </a>

        <h2 class="mt-4 text-xl font-bold text-slate-900">Edit Pengguna</h2>
        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi akun dan hak akses pengguna.
        </p>
    </div>

    <form action="{{ route('users.update', $user) }}" method="POST"
        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        @csrf
        @method('PUT')

        <div class="space-y-5 p-5 sm:p-6">

            {{-- User Information --}}
            <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-4">
                <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary-muted text-base font-bold text-primary">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ $user->name }}
                    </p>
                    <p class="truncate text-xs text-slate-500">
                        {{ $user->email }}
                    </p>
                </div>
            </div>

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 @error('name') border-red-400 @enderror"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                    Email <span class="text-red-500">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 @error('email') border-red-400 @enderror"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="mb-2 block text-sm font-medium text-slate-700">
                    Role Pengguna <span class="text-red-500">*</span>
                </label>
                <select
                    id="role"
                    name="role"
                    required
                    class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 @error('role') border-red-400 @enderror"
                >
                    <option value="">Pilih role pengguna</option>
                    @foreach ($roles as $role)
                        <option
                            value="{{ $role->name }}"
                            @selected(old('role', $user->roles->first()?->name) === $role->name)
                        >
                            {{ str_replace('_', ' ', ucfirst($role->name)) }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="border-t border-slate-100 pt-5">
                <h3 class="text-sm font-semibold text-slate-900">Ubah Password</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Kosongkan jika tidak ingin mengubah password pengguna.
                </p>
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                    Password Baru
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    placeholder="Masukkan password baru"
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 @error('password') border-red-400 @enderror"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                    Konfirmasi Password Baru
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/10"
                >
            </div>

        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 bg-slate-50 px-5 py-4 sm:flex-row sm:px-6">
            <a href="{{ route('users.index') }}"
                class="rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-100">
                Batal
            </a>

            <button type="submit"
                class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-primary-foreground transition hover:bg-primary-hover">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
