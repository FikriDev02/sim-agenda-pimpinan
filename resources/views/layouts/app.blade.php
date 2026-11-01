
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Agenda Pimpinan | UMK')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-umk.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">

    @php
        $user = auth()->user();
        $role = $user?->getRoleNames()->first();
        $roleLabel = str_replace('_', ' ', $role ?? 'pengguna');
        $userInitial = strtoupper(substr($user?->name ?? 'U', 0, 1));

        /*
        |--------------------------------------------------------------------------
        | Sidebar Navigation
        |--------------------------------------------------------------------------
        */

        $navigation = [
            [
                'title' => '',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => ['dashboard'],
                        'icon' => 'layout-dashboard',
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
                        'icon' => 'calendar-days',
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
                        'label' => 'Master Pengguna',
                        'route' => 'users.index',
                        'active' => ['users.*'],
                        'icon' => 'user-cog',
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

        $visibleNavigation = collect($navigation)
            ->map(function (array $group) use ($role) {
                $group['items'] = collect($group['items'])
                    ->filter(fn (array $item) => in_array($role, $item['roles']) && Route::has($item['route']));

                return $group;
            })
            ->filter(fn (array $group) => $group['items']->isNotEmpty());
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
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-red-800/20 bg-primary text-white shadow-xl shadow-red-950/10 transition-transform duration-300 lg:translate-x-0"
        >

            {{-- Brand --}}
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/15 px-4">

                <div class="flex min-w-0 items-center gap-2">

                    <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden p-1">
                        <img
                            src="{{ asset('images/logo-umk.png') }}"
                            alt="Logo Universitas Muhammadiyah Kendari"
                            class="size-full object-contain"
                        >
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-white">
                            Sistem Informasi Manajemen
                        </p>
                        <p class="truncate text-sm font-bold text-white">
                            Agenda Pimpinan UMK
                        </p>
                    </div>

                </div>

                {{-- Close Sidebar --}}
                <button
                    type="button"
                    onclick="toggleSidebar()"
                    class="rounded-lg p-2 text-red-100 transition-colors hover:bg-white/10 hover:text-white lg:hidden"
                    aria-label="Tutup menu"
                >
                    <i data-lucide="x" class="size-5"></i>
                </button>

            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-7 overflow-y-auto px-3 py-6">
                @foreach ($visibleNavigation as $group)
                    <div>
                        <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-red-100/65">
                            {{ $group['title'] }}
                        </p>

                        <div class="space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $isActive = collect($item['active'])
                                        ->contains(fn (string $pattern) => request()->routeIs($pattern));
                                @endphp

                                <a
                                    href="{{ route($item['route']) }}"
                                    @if ($isActive) aria-current="page" @endif
                                    @class([
                                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                                        'bg-white text-primary shadow-sm' => $isActive,
                                        'text-red-50 hover:bg-white/10 hover:text-white' => ! $isActive,
                                    ])
                                >
                                    <i data-lucide="{{ $item['icon'] }}" class="size-5 shrink-0"></i>

                                    <span>{{ $item['label'] }}</span>

                                    @if ($isActive)
                                        <span class="ml-auto size-1.5 rounded-full bg-primary"></span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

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
                        <i data-lucide="menu" class="size-5"></i>
                    </button>

                </div>

                <div class="flex shrink-0 items-center gap-3">

                    <div class="flex min-w-0 items-center gap-3">

                        <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary-muted text-sm font-semibold text-primary">
                            {{ $userInitial }}
                        </div>

                        <div class="hidden min-w-0 text-left sm:block">
                            <p class="max-w-48 truncate text-sm font-semibold text-slate-800">
                                {{ $user?->name }}
                            </p>

                            <p class="text-xs capitalize text-slate-500">
                                {{ $roleLabel }}
                            </p>
                        </div>

                    </div>

                    <div class="mx-1 hidden h-8 border-l border-slate-200 sm:block"></div>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        >
                            <i data-lucide="log-out" class="size-4"></i>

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
        lucide.createIcons();
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

</body>
</html>
