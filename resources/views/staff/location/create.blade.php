@extends('layouts.app')
@section('title', 'Tambah Lokasi')
@section('page-title', 'Tambah Lokasi')
@section('content')
<div class="mx-auto max-w-3xl space-y-6"><div><a href="{{ route('locations.index') }}" class="text-sm text-slate-500 hover:text-primary">← Kembali ke Lokasi</a><h2 class="mt-3 text-xl font-semibold text-slate-900">Tambah Lokasi</h2><p class="mt-1 text-sm text-slate-500">Tambahkan lokasi yang dapat dipilih pemohon.</p></div>
@if ($errors->any())<div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form action="{{ route('locations.store') }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6">
    @csrf
    @include('staff.location._form', ['submitLabel' => 'Simpan Lokasi'])
</form></div>
@endsection
