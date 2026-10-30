
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Agenda Pimpinan UMK</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 p-5 font-sans text-slate-900">

    <div class="w-full max-w-lg rounded-xl border border-slate-200 bg-white p-8 text-center shadow-sm">

        <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-primary-muted text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-7">
                <rect x="3" y="4" width="18" height="17" rx="2"/>
                <path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
        </div>

        <h1 class="mt-5 text-xl font-bold text-slate-900">
            Selamat Datang, {{ auth()->user()->name }}
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Akun Anda berhasil masuk. Dashboard untuk role Anda sedang dalam tahap pengembangan.
        </p>

        <form action="{{ route('logout') }}" method="POST" class="mt-6">
            @csrf
            <button
                type="submit"
                class="inline-flex h-10 items-center justify-center rounded-lg bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover"
            >
                Keluar
            </button>
        </form>

    </div>

</body>
</html>
