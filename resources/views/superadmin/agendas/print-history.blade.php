<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Riwayat Agenda</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-900 print:bg-white print:p-0">
    <main class="mx-auto max-w-5xl bg-white p-8 shadow-sm print:max-w-none print:p-0 print:shadow-none">
        <div class="mb-6 grid items-center gap-4 border-b border-slate-200 pb-5 sm:grid-cols-[1fr_auto_1fr]">
            <div>
                <img src="{{ asset('images/logo-new.jpeg') }}" alt="Universitas Muhammadiyah Kendari" class="h-auto w-full max-w-[12rem] object-contain object-left">
            </div>
            <div class="text-center">
                <h1 class="text-lg font-bold">LAPORAN RIWAYAT & ARSIP AGENDA</h1>
                <h1 class="text-lg font-bold">UNIVERSITAS MUHAMMDIYAH KENDARI</h1>
            </div>
            <div class="flex justify-start sm:justify-end">
                <button type="button" onclick="window.print()" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground print:hidden">
                    Cetak
                </button>
            </div>
        </div>

        <table class="w-full border-collapse text-left text-xs">
            <thead>
                <tr class="border-y border-slate-300 bg-slate-50 text-slate-600">
                    <th class="w-10 px-3 py-2 text-center font-semibold">No</th>
                    <th class="px-3 py-2 font-semibold">Tanggal & Waktu</th>
                    <th class="px-3 py-2 font-semibold">Judul Agenda</th>
                    <th class="px-3 py-2 font-semibold">Instansi/Lembaga</th>
                    <th class="px-3 py-2 font-semibold">Lokasi</th>
                    <th class="px-3 py-2 text-center font-semibold">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatList as $agenda)
                    <tr class="border-b border-slate-200">
                        <td class="px-3 py-3 text-center">{{ $loop->iteration }}</td>
                        <td class="px-3 py-3">
                            {{ $agenda->agenda_date->format('d M Y') }}<br>
                            <span class="text-slate-500">{{ substr($agenda->start_time, 0, 5) }}–{{ substr($agenda->end_time, 0, 5) }} WITA</span>
                        </td>
                        <td class="px-3 py-3 font-semibold">{{ $agenda->title }}</td>
                        <td class="px-3 py-3">{{ $agenda->request?->institution ?: '-' }}</td>
                        <td class="px-3 py-3">{{ $agenda->location }}</td>
                        <td class="px-3 py-3 text-center">{{ $agenda->execution_status === 'selesai' ? 'Selesai Terlaksana' : 'Dibatalkan' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center text-slate-500">Belum ada arsip riwayat agenda kegiatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>
</html>
