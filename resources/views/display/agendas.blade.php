<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="300">
    <title>Jadwal Pimpinan - UMK</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-umk.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <main class="mx-auto min-h-screen max-w-7xl px-4 py-6 sm:px-8 sm:py-10">
        <header class="mb-8 flex flex-col gap-2 border-b border-slate-200 pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/logo-umk.png') }}" alt="Logo Universitas Muhammadiyah Kendari" class="size-16 object-contain">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Universitas Muhammadiyah Kendari</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900 sm:text-3xl">Jadwal Pimpinan</h1>                
                </div>
            </div>
            <div>
                <p class="mt-0 text-sm font-semibold text-slate-700">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>
        </header>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 bg-primary px-5 py-4 text-white sm:px-7">
                <h2 class="text-lg font-bold">Agenda Pimpinan</h2>
                <p class="mt-1 text-sm text-red-100">Informasi jadwal dapat berubah sesuai pembaruan sistem.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-170 text-left">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold sm:px-7">Tanggal & Waktu</th>
                            <th class="px-5 py-4 font-semibold">Agenda</th>
                            <th class="px-5 py-4 font-semibold">Pimpinan</th>
                            <th class="px-5 py-4 font-semibold">Lokasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($agendas as $agenda)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-5 align-bottom sm:px-7">
                                    <p class="font-semibold text-slate-800">{{ $agenda->agenda_date->locale('id')->translatedFormat('d M Y') }}</p>
                                    <p class="mt-1 text-sm text-primary">{{ substr($agenda->start_time, 0, 5) }} – {{ substr($agenda->end_time, 0, 5) }} WITA</p>
                                </td>
                                <td class="px-5 py-5">
                                    <p class="font-semibold text-slate-800">{{ $agenda->title }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-5 text-slate-700">{{ $agenda->leader->name }}</td>
                                <td class="px-5 py-5 text-slate-700">{{ $agenda->location }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-16 text-center sm:px-7">
                                    <p class="font-semibold text-slate-700">Belum ada jadwal pimpinan.</p>
                                    <p class="mt-1 text-sm text-slate-500">Agenda terjadwal akan tampil di halaman ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <p class="mt-5 text-center text-xs text-slate-400">Halaman ini diperbarui otomatis setiap 5 menit.</p>
    </main>
</body>

</html>
