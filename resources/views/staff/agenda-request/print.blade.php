<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Agenda Masuk</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-slate-100 p-6 font-sans text-slate-900 print:bg-white print:p-0">
    <main class="mx-auto max-w-5xl bg-white p-8 shadow-sm print:max-w-none print:p-0 print:shadow-none">
        <div class="mb-6 grid items-center gap-4 border-b border-slate-200 pb-5 sm:grid-cols-[1fr_auto_1fr]">
            <div>
                <img src="{{ asset('images/logo-new.jpeg') }}" alt="Universitas Muhammadiyah Kendari"
                    class="h-auto w-full max-w-[12rem] object-contain object-left">
            </div>
            <div class="text-center">
                <h1 class="text-lg font-bold">LAPORAN AGENDA MASUK</h1>
                <h1 class="text-lg font-bold">UNIVERSITAS MUHAMMADIYAH KENDARI</h1>
            </div>
            <div class="flex justify-start sm:justify-end">
                <button type="button" onclick="window.print()"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground print:hidden">
                    Cetak
                </button>
            </div>
        </div>

        <table class="w-full border-collapse text-left text-xs">
            <thead>
                <tr class="border-y border-slate-300 bg-slate-50 text-slate-600">
                    <th class="w-10 px-3 py-2 text-center font-semibold">No</th>
                    {{-- <th class="px-3 py-2 font-semibold">Pemohon</th> --}}
                    <th class="px-3 py-2 font-semibold">Instansi/Lembaga</th>
                    <th class="px-3 py-2 font-semibold">Pimpinan Tujuan</th>
                    <th class="px-3 py-2 font-semibold">Agenda</th>
                    <th class="px-3 py-2 font-semibold">Tanggal & Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $request)
                    <tr class="border-b border-slate-200">
                        <td class="px-3 py-3 text-center">{{ $loop->iteration }}</td>
                        {{-- <td class="px-3 py-3">{{ $request->applicant->name }}</td> --}}
                        <td class="px-3 py-3">{{ $request->institution ?: '-' }}</td>
                        <td class="px-3 py-3">{{ $request->leader->name }}</td>
                        <td class="px-3 py-3 font-semibold">{{ $request->title }}</td>
                        <td class="whitespace-nowrap px-3 py-3">
                            {{ $request->agenda_date->locale('id')->translatedFormat('d M Y') }}<br>
                            <span
                                class="text-slate-500">{{ substr($request->start_time, 0, 5) }}–{{ substr($request->end_time, 0, 5) }}
                                WITA</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-3 py-8 text-center text-slate-500">Belum ada agenda masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </main>
</body>

</html>
