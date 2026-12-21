<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="300">
    <title>Jadwal Pimpinan - UMK</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-umk.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Running text */
        .agenda-ticker {
            overflow: hidden;
        }

        .agenda-ticker-track {
            display: flex;
            width: max-content;
            animation: agenda-ticker-scroll 15s linear infinite;
        }

        .agenda-ticker-group {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 4rem;
            padding-right: 4rem;
        }

        .agenda-ticker-group span {
            white-space: nowrap;
        }

        /* Animasi berjalan tanpa jeda */
        @keyframes agenda-ticker-scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        /* Animasi berhenti sementara */
        .agenda-ticker:hover .agenda-ticker-track,
        .agenda-ticker:focus .agenda-ticker-track {
            animation-play-state: paused;
        }

        /* Dukungan pengurangan animasi */
        @media (prefers-reduced-motion: reduce) {
            .agenda-ticker-track {
                width: 100%;
                animation: none;
            }

            .agenda-ticker-group {
                width: 100%;
                padding: 0;
                justify-content: center;
            }

            .agenda-ticker-repeat {
                display: none;
            }

            .agenda-ticker-group span {
                white-space: normal;
                padding-inline: 1rem;
                text-align: center;
            }
        }
    </style>

</head>

<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">

    <main class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-5 sm:px-8 sm:py-8">

        {{-- Header Display Agenda --}}
        <header
            class="mb-8 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white px-5 py-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-7">

            {{-- Logo dan judul --}}
            <div class="flex min-w-0 items-center gap-4">

                <img src="{{ asset('images/logo-new.jpeg') }}" alt="Universitas Muhammadiyah Kendari"
                    class="h-auto w-full max-w-[18rem] object-contain object-left">

                <div class="shrink-0 border-l-4 border-primary pl-4">

                    <h1 class="text-lg font-bold text-primary sm:text-xl">
                        JADWAL PIMPINAN
                    </h1>

                </div>

            </div>

            {{-- Jam dan tanggal realtime --}}
            <div
                class="shrink-0 border-t border-slate-100 pt-4 sm:border-t-0 sm:border-l sm:pl-7 sm:pt-0 sm:text-right">

                <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-400">
                    Hari ini
                </p>

                {{-- Jam realtime WITA --}}
                <div class="mt-1 flex items-baseline gap-2 sm:justify-end">

                    <span id="agenda-clock" class="text-3xl font-bold tabular-nums text-primary">

                        {{ now('Asia/Makassar')->format('H:i:s') }}

                    </span>

                    <span class="text-xs font-semibold text-slate-500">
                        WITA
                    </span>

                </div>

                {{-- Tanggal realtime --}}
                <p id="agenda-current-date" class="mt-1 text-sm font-semibold text-slate-700">

                    {{ now('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y') }}

                </p>

            </div>

        </header>

        {{-- Daftar Agenda Pimpinan --}}
        <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

            {{-- Judul tabel --}}
            <div class="border-b border-slate-200 bg-primary px-5 py-4 text-white sm:px-7">

                <h2 class="text-lg font-bold">
                    Agenda Pimpinan
                </h2>

                <p class="mt-1 text-sm text-red-100">
                    Informasi jadwal dapat berubah sesuai pembaruan sistem.
                </p>

            </div>

            {{-- Tabel Agenda --}}
            <div class="overflow-x-auto">

                <table class="w-full min-w-170 text-left">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                        <tr>

                            <th class="px-5 py-4 font-semibold sm:px-7">
                                Tanggal &amp; Waktu
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Agenda
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Pimpinan
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Lokasi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($agendas as $agenda)
                            <tr class="transition-colors hover:bg-slate-50">

                                {{-- Tanggal dan waktu agenda --}}
                                <td class="whitespace-nowrap px-5 py-5 align-bottom sm:px-7">

                                    <p class="font-semibold text-slate-800">

                                        {{ $agenda->agenda_date->locale('id')->translatedFormat('d M Y') }}

                                    </p>

                                    <p class="mt-1 text-sm text-primary">

                                        {{ substr($agenda->start_time, 0, 5) }} –
                                        {{ substr($agenda->end_time, 0, 5) }} WITA

                                    </p>

                                </td>

                                {{-- Judul agenda --}}
                                <td class="px-5 py-5">

                                    <p class="font-semibold text-slate-800">

                                        {{ $agenda->title }}

                                    </p>

                                </td>

                                {{-- Pimpinan --}}
                                <td class="whitespace-nowrap px-5 py-5 text-slate-700">

                                    {{ $agenda->leader->name }}

                                </td>

                                {{-- Lokasi agenda --}}
                                <td class="px-5 py-5 text-slate-700">

                                    {{ $agenda->location }}

                                </td>

                            </tr>

                        @empty

                            {{-- Kondisi ketika agenda kosong --}}
                            <tr>

                                <td colspan="4" class="px-5 py-16 text-center sm:px-7">

                                    <p class="font-semibold text-slate-700">
                                        Belum ada jadwal pimpinan.
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Agenda terjadwal akan tampil di halaman ini.
                                    </p>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        {{-- Informasi pembaruan otomatis --}}
        <p class="mt-5 text-center text-xs text-slate-400">
            Halaman ini diperbarui otomatis setiap 5 menit.
        </p>

        {{-- Running Text --}}
        <footer class="mt-auto pt-6">

            @php
                $runningText =
                    'Selamat Datang di Layanan Informasi Agenda dan Kegiatan Rektor Universitas Muhammadiyah Kendari';
            @endphp

            <div class="agenda-ticker rounded-xl bg-primary py-3 text-white shadow-sm" tabindex="0"
                aria-label="Informasi layanan agenda">

                <div class="agenda-ticker-track text-base font-semibold sm:text-lg">

                    {{-- Kelompok teks pertama --}}
                    <div class="agenda-ticker-group">

                        <span>
                            {{ $runningText }}
                        </span>

                        <span class="agenda-ticker-repeat" aria-hidden="true">
                            {{ $runningText }}
                        </span>

                    </div>

                    {{-- Kelompok teks kedua untuk pengulangan --}}
                    <div class="agenda-ticker-group agenda-ticker-repeat" aria-hidden="true">

                        <span>
                            {{ $runningText }}
                        </span>

                        <span>
                            {{ $runningText }}
                        </span>

                    </div>

                </div>

            </div>

        </footer>

    </main>

    {{-- JavaScript Jam Realtime --}}
    <script>
        const agendaClock =
            document.getElementById('agenda-clock');

        const agendaCurrentDate =
            document.getElementById('agenda-current-date');

        // Format waktu 24 jam dengan zona WITA
        const timeFormatter = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Makassar',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hourCycle: 'h23'
        });

        // Format tanggal dalam bahasa Indonesia
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        // Fungsi pembaruan jam dan tanggal
        function updateAgendaClock() {

            const currentTime = new Date();

            agendaClock.textContent =
                timeFormatter.format(currentTime);

            agendaCurrentDate.textContent =
                dateFormatter.format(currentTime);

        }

        // Menampilkan jam saat halaman pertama dibuka
        updateAgendaClock();

        // Memperbarui jam setiap satu detik
        setInterval(updateAgendaClock, 1000);
    </script>

</body>

</html>




{{-- <!DOCTYPE html>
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
    <main class="mx-auto min-h-screen max-w-7xl px-4 py-5 sm:px-8 sm:py-8">
        <header
            class="mb-8 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white px-5 py-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-7">
            <div class="flex min-w-0 items-center gap-4">
                <img src="{{ asset('images/logo-new.jpeg') }}" alt="Universitas Muhammadiyah Kendari"
                    class="h-auto w-full max-w-[18rem] object-contain object-left">
                <div class="shrink-0 border-l-4 border-primary pl-4">
                    <h1 class="text-lg font-bold text-primary sm:text-xl">JADWAL PIMPINAN</h1>
                </div>
            </div>
            <div
                class="shrink-0 border-t border-slate-100 pt-4 sm:border-t-0 sm:border-l sm:pl-7 sm:pt-0 sm:text-right">
                <p class="text-xs font-medium uppercase tracking-[0.18em] text-slate-400">Hari ini</p>
                <p class="mt-1 text-sm font-semibold text-slate-700">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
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
                                    <p class="font-semibold text-slate-800">
                                        {{ $agenda->agenda_date->locale('id')->translatedFormat('d M Y') }}</p>
                                    <p class="mt-1 text-sm text-primary">{{ substr($agenda->start_time, 0, 5) }} –
                                        {{ substr($agenda->end_time, 0, 5) }} WITA</p>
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
                                    <p class="mt-1 text-sm text-slate-500">Agenda terjadwal akan tampil di halaman ini.
                                    </p>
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

</html> --}}
