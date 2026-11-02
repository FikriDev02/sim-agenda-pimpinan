@extends('layouts.app')

@section('title', 'Master Lokasi')
@section('page-title', 'Master Lokasi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Master Lokasi</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola lokasi yang dapat dipilih pemohon saat mengajukan agenda.</p>
        </div>
        <a href="{{ route('locations.create') }}" class="rounded-lg bg-primary px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-primary-hover">Tambah Lokasi</a>
    </div>

    @if (session('success')) <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div> @endif
    @if ($errors->any()) <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div> @endif

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Total Lokasi</p><p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stats['total'] }}</p></div>
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Aktif</p><p class="mt-2 text-2xl font-semibold text-green-600">{{ $stats['active'] }}</p></div>
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Nonaktif</p><p class="mt-2 text-2xl font-semibold text-slate-500">{{ $stats['inactive'] }}</p></div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <form method="GET" action="{{ route('locations.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari lokasi..." class="min-w-0 flex-1 rounded-lg border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-primary">
            <select name="status" class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-primary"><option value="">Semua Status</option><option value="active" @selected(request('status') === 'active')>Aktif</option><option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option></select>
            <button class="rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-hover">Filter</button>
            <a href="{{ route('locations.index') }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white"><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3 font-medium">Nama Lokasi</th><th class="px-5 py-3 font-medium">Deskripsi</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 text-right font-medium">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($locations as $location)
            <tr class="hover:bg-slate-50/70"><td class="px-5 py-4 font-medium text-slate-900">{{ $location->name }}</td><td class="px-5 py-4 text-slate-600">{{ $location->description ?: '-' }}</td><td class="px-5 py-4">@if ($location->is_active)<span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>@else<span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Nonaktif</span>@endif</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('locations.edit', $location) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Edit</a><form method="POST" action="{{ route('locations.toggle-status', $location) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status lokasi ini?')">@csrf @method('PATCH')<button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium {{ $location->is_active ? 'text-red-600 hover:bg-red-50' : 'text-green-700 hover:bg-green-50' }}">{{ $location->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form></div></td></tr>
        @empty <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada lokasi.</td></tr> @endforelse
    </tbody></table></div>@if ($locations->hasPages())<div class="border-t border-slate-200 px-5 py-4">{{ $locations->links() }}</div>@endif</div>
</div>
@endsection
