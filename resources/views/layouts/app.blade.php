
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Agenda Pimpinan | UMK')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-umk.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">

    @php
        $user = auth()->user();
        $role = $user?->getRoleNames()->first() ?? 'Pengguna';

        /*
        |--------------------------------------------------------------------------
        | Sidebar Navigation
        |--------------------------------------------------------------------------
        */

        $navigation = [
            [
                'title' => 'Menu Utama',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => ['dashboard'],
                        'icon' => 'grid',
                        'roles' => [
                            'superadmin',
                            'staff_pimpinan',
                            'pimpinan',
                            'pemohon',
                        ],
                    ],
                ],
            ],

            [
                'title' => 'Manajemen Agenda',
                'items' => [
                    [
                        'label' => 'Agenda Masuk',
                        'route' => 'agenda-requests.inbox',
                        'active' => ['agenda-requests.inbox'],
                        'icon' => 'inbox',
                        'roles' => [
                            'staff_pimpinan',
                            'superadmin',
                        ],
                    ],
                    [
                        'label' => 'Permohonan Saya',
                        'route' => 'agenda-requests.index',
                        'active' => ['agenda-requests.index', 'agenda-requests.create', 'agenda-requests.edit'],
                        'icon' => 'inbox',
                        'roles' => ['pemohon'],
                    ],
                    [
                        'label' => 'Persetujuan Agenda',
                        'route' => 'agenda-requests.approvals',
                        'active' => ['agenda-requests.approvals'],
                        'icon' => 'inbox',
                        'roles' => ['pimpinan'],
                    ],
                    [
                        'label' => 'Jadwal Pimpinan',
                        'route' => 'agendas.index',
                        'active' => ['agendas.index', 'agendas.show'],
                        'icon' => 'calendar',
                        'roles' => [
                            'staff_pimpinan',
                            'pimpinan',
                            'superadmin',
                        ],
                    ],
                ],
            ],

            [
                'title' => 'Data Master',
                'items' => [
                    [
                        'label' => 'Master Pimpinan',
                        'route' => 'master-pimpinan.index',
                        'active' => ['master-pimpinan.*'],
                        'icon' => 'users',
                        'roles' => [
                            'staff_pimpinan',
                            'superadmin',
                        ],
                    ],
                    [
                        'label' => 'Jenis Pertemuan',
                        'route' => 'meeting-types.index',
                        'active' => ['meeting-types.*'],
                        'icon' => 'tags',
                        'roles' => [
                            'staff_pimpinan',
                            'superadmin',
                        ],
                    ],
                    [
                        'label' => 'Manajemen Pengguna',
                        'route' => 'users.index',
                        'active' => ['users.*'],
                        'icon' => 'user-cog',
                        'roles' => [
                            'superadmin',
                        ],
                    ],
                ],
            ],

            [
                'title' => 'Sistem',
                'items' => [
                    [
                        'label' => 'Laporan',
                        'route' => 'reports.index',
                        'active' => ['reports.*'],
                        'icon' => 'chart',
                        'roles' => [
                            'staff_pimpinan',
                            'pimpinan',
                            'superadmin',
                        ],
                    ],
                    [
                        'label' => 'Riwayat Agenda',
                        'route' => 'agendas.history',
                        'active' => ['agendas.history'],
                        'icon' => 'history',
                        'roles' => [
                            'superadmin',
                        ],
                    ],
                ],
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Sidebar Icons
        |--------------------------------------------------------------------------
        */

        $iconPaths = [
            'grid' => 'M3 3h7v7H3z M14 3h7v7h-7z M14 14h7v7h-7z M3 14h7v7H3z',

            'inbox' => 'M4 4h16v12h-4l-2 3h-4l-2-3H4z M4 12h5l2 3h2l2-3h5',

            'users' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M20 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',

            'user-cog' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M19 8v3 M17.5 9.5h3 M19 15v2 M17.5 16.5h3',

            'tags' => 'M20 13l-7 7-10-10V3h7l10 10z M7 7h.01',

            'calendar' => 'M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z',

            'chart' => 'M3 3v18h18 M18 17V9 M13 17V5 M8 17v-3',

            'history' => 'M3 12a9 9 0 1 0 3-6.7L3 8 M3 3v5h5 M12 7v5l4 2',
        ];
    @endphp

    <div class="min-h-screen">

        {{-- Mobile Sidebar Overlay --}}
        <div
            id="sidebar-overlay"
            class="fixed inset-0 z-40 hidden bg-slate-950/40 lg:hidden"
            onclick="toggleSidebar()"
        ></div>

        {{-- Sidebar --}}
        <aside
            id="sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-300 lg:translate-x-0"
        >

            {{-- Brand --}}
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 px-6">

                <div class="flex min-w-0 items-center gap-3">

                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary text-sm font-bold text-primary-foreground">
                        UMK
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-900">
                            Agenda Pimpinan
                        </p>

                        <p class="truncate text-xs text-slate-500">
                            Universitas Muhammadiyah Kendari
                        </p>
                    </div>

                </div>

                {{-- Close Sidebar --}}
                <button
                    type="button"
                    onclick="toggleSidebar()"
                    class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                    aria-label="Tutup menu"
                >
                    <svg
                        class="size-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>

            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-7 overflow-y-auto px-3 py-6">

                @foreach ($navigation as $group)

                    @php
                        $visibleItems = collect($group['items'])
                            ->filter(function ($item) use ($role) {
                                return in_array($role, $item['roles'])
                                    && Route::has($item['route']);
                            });
                    @endphp

                    @if ($visibleItems->isNotEmpty())

                        <div>

                            <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                {{ $group['title'] }}
                            </p>

                            <div class="space-y-1">

                                @foreach ($visibleItems as $item)

                                    @php
                                        $isActive = collect($item['active'])
                                            ->contains(
                                                fn ($pattern) => request()->routeIs($pattern)
                                            );
                                    @endphp

                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if ($isActive)
                                            aria-current="page"
                                        @endif
                                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors
                                        {{ $isActive
                                            ? 'bg-primary-muted text-primary'
                                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                                    >

                                        <svg
                                            class="size-5 shrink-0"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="{{ $iconPaths[$item['icon']] }}"/>
                                        </svg>

                                        <span>
                                            {{ $item['label'] }}
                                        </span>

                                        @if ($isActive)
                                            <span class="ml-auto size-1.5 rounded-full bg-primary"></span>
                                        @endif

                                    </a>

                                @endforeach

                            </div>

                        </div>

                    @endif

                @endforeach

            </nav>

            {{-- Sidebar Footer --}}
            <div class="border-t border-slate-200 p-4">

                <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-3">

                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary-muted text-sm font-semibold text-primary">
                        {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-800">
                            {{ $user?->name }}
                        </p>

                        <p class="truncate text-xs capitalize text-slate-500">
                            {{ str_replace('_', ' ', $role) }}
                        </p>
                    </div>

                </div>

            </div>

        </aside>

        {{-- Main Content --}}
        <div class="min-h-screen lg:pl-72">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">

                <div class="flex min-w-0 items-center gap-3">

                    {{-- Mobile Menu Button --}}
                    <button
                        type="button"
                        onclick="toggleSidebar()"
                        class="rounded-lg p-2 text-slate-600 transition-colors hover:bg-slate-100 lg:hidden"
                        aria-label="Buka menu"
                    >
                        <svg
                            class="size-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-800">
                            @yield('page-title', 'Dashboard')
                        </p>
                    </div>

                </div>

                <div class="flex shrink-0 items-center gap-3">

                    <div class="hidden text-right sm:block">

                        <p class="text-sm font-semibold text-slate-800">
                            {{ $user?->name }}
                        </p>

                        <p class="text-xs capitalize text-slate-500">
                            {{ str_replace('_', ' ', $role) }}
                        </p>

                    </div>

                    <div class="flex size-9 items-center justify-center rounded-full bg-primary-muted text-sm font-semibold text-primary sm:hidden">
                        {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                    </div>

                    <div class="mx-1 hidden h-8 border-l border-slate-200 sm:block"></div>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        >
                            <svg
                                class="size-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4 M16 17l5-5-5-5 M21 12H9"
                                />
                            </svg>

                            <span class="hidden sm:inline">
                                Keluar
                            </span>
                        </button>

                    </form>

                </div>

            </header>

            {{-- Page Content --}}
            <main class="p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- Sidebar Script --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

</body>
</html>
