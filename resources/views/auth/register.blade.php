
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar - Agenda Pimpinan UMK</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-umk.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-slate-50 p-5 font-sans text-slate-800 antialiased">

    <main class="flex min-h-screen w-full max-w-5xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5 md:min-h-0 md:flex-row">

        {{-- Panel Kiri: Branding --}}
        <section class="relative flex w-full flex-col items-center justify-center bg-gradient-to-br from-primary-hover to-primary px-6 py-10 text-center text-white md:w-5/12 md:px-10 md:py-12">

            <div class="mb-6 flex size-24 items-center justify-center rounded-full border-4 border-white/30 bg-white p-2 shadow-lg">
                <img
                    src="{{ asset('images/logo-umk.png') }}"
                    alt="Logo Universitas Muhammadiyah Kendari"
                    class="size-full object-contain"
                    onerror="handleLogoError(this)"
                >
            </div>

            <h1 class="text-lg font-extrabold uppercase leading-relaxed tracking-wide">
                Sistem Informasi Manajemen Agenda Pimpinan
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-white/85">
                Universitas Muhammadiyah Kendari
            </p>

        </section>

        {{-- Panel Kanan: Form Register --}}
        <section class="flex w-full flex-col justify-center px-6 py-10 sm:px-10 md:w-7/12 md:px-12 md:py-12">

            <div class="mb-8">
                <h2 class="text-2xl font-bold tracking-tight text-primary">
                    Buat Akun Baru
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    Daftarkan akun Anda untuk mulai mengajukan agenda pimpinan.
                </p>
            </div>

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="mb-4 rounded-md border-l-4 border-primary bg-primary-muted px-4 py-3 text-sm text-primary">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Register --}}
            <form
                action="{{ route('register.store') }}"
                method="POST"
                class="space-y-5"
            >
                @csrf

                {{-- Nama Lengkap --}}
                <div class="space-y-2">
                    <label
                        for="name"
                        class="block text-sm font-semibold text-slate-700"
                    >
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                        autofocus
                        class="h-11 w-full rounded-lg border border-slate-200 bg-white px-4 text-sm text-slate-800 outline-none transition-all placeholder:text-slate-400 focus:border-primary"
                    >
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label
                        for="email"
                        class="block text-sm font-semibold text-slate-700"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@umkendari.ac.id"
                        autocomplete="email"
                        required
                        class="h-11 w-full rounded-lg border border-slate-200 bg-white px-4 text-sm text-slate-800 outline-none transition-all placeholder:text-slate-400 focus:border-primary"
                    >
                </div>

                {{-- Password --}}
                <div class="space-y-2">
                    <label
                        for="password"
                        class="block text-sm font-semibold text-slate-700"
                    >
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                        class="h-11 w-full rounded-lg border border-slate-200 bg-white px-4 text-sm text-slate-800 outline-none transition-all placeholder:text-slate-400 focus:border-primary"
                    >
                </div>

                {{-- Konfirmasi Password --}}
                <div class="space-y-2">
                    <label
                        for="password_confirmation"
                        class="block text-sm font-semibold text-slate-700"
                    >
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                        class="h-11 w-full rounded-lg border border-slate-200 bg-white px-4 text-sm text-slate-800 outline-none transition-all placeholder:text-slate-400 focus:border-primary"
                    >
                </div>

                {{-- Informasi Role --}}
                <div class="rounded-lg bg-primary-muted px-4 py-3">
                    <p class="text-sm leading-relaxed text-primary">
                        Pendaftaran ini akan membuat akun dengan akses sebagai
                        <span class="font-semibold">Pemohon</span>.
                    </p>
                </div>

                {{-- Tombol Register --}}
                <button
                    type="submit"
                    class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                >
                    Daftar Sekarang
                </button>

            </form>

            {{-- Link Login --}}
            <div class="mt-5 text-center">
                <p class="text-sm text-slate-500">
                    Sudah memiliki akun?
                    <a
                        href="{{ route('login') }}"
                        class="font-semibold text-primary transition-colors hover:text-primary-hover"
                    >
                        Masuk sekarang
                    </a>
                </p>
            </div>

            {{-- Footer --}}
            <div class="mt-8 border-t border-slate-100 pt-5 text-center">
                <p class="text-sm leading-relaxed text-slate-500">
                    Sistem Informasi Manajemen Agenda Pimpinan
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    &copy; {{ date('Y') }} Universitas Muhammadiyah Kendari
                </p>
            </div>

        </section>

    </main>

    <script>
        function handleLogoError(image) {
            image.onerror = null;
            image.src = "{{ asset('images/umk.jpg') }}";
        }
    </script>

</body>
</html>
