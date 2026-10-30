<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Agenda Pimpinan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-50 p-4 text-zinc-950 sm:p-8">
    <main class="mx-auto max-w-3xl">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-zinc-500">
                Authentication berhasil
            </p>

            <h1 class="mt-2 text-2xl font-semibold">
                Halo, {{ auth()->user()->name }}
            </h1>

            <p class="mt-2 text-sm text-zinc-600">
                Selamat datang di Sistem Informasi Manajemen Agenda Pimpinan.
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf

                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-md bg-zinc-900 px-4 text-sm font-medium text-white hover:bg-zinc-800"
                >
                    Keluar
                </button>
            </form>
        </div>
    </main>
</body>
</html>