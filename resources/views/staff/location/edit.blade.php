@extends('layouts.app')
@section('title', 'Edit Lokasi')
@section('page-title', 'Edit Lokasi')
@section('content')
<div class="mx-auto max-w-3xl space-y-6"><div><a href="{{ route('locations.index') }}" class="text-sm text-slate-500 hover:text-primary">← Kembali ke Lokasi</a><h2 class="mt-3 text-xl font-semibold text-slate-900">Edit Lokasi</h2><p class="mt-1 text-sm text-slate-500">Perbarui nama atau deskripsi lokasi.</p></div>
@if ($errors->any())<div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form action="{{ route('locations.update', $location) }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6">
    @csrf
    @method('PUT')
    @include('staff.location._form', ['submitLabel' => 'Simpan Perubahan'])
</form></div>
@endsection
