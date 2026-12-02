
<nav class="relative z-50">

    @php
        $user = Auth::user();

        $dashboardRoute = match ($user->role) {
            'siswa' => 'siswa.dashboard',
            'guru' => 'guru.dashboard',
            default => 'dashboard',
        };

        $menus = match ($user->role) {
'siswa' => [
    ['label' => 'Dashboard', 'route' => 'siswa.dashboard', 'active' => 'siswa.dashboard', 'icon' => 'home'],
    ['label' => 'Tugas Produksi', 'route' => 'siswa.tasks.index', 'active' => 'siswa.tasks.*', 'icon' => 'list'],
    ['label' => 'Progres', 'route' => 'siswa.progress.index', 'active' => 'siswa.progress.*', 'icon' => 'chart'],
    ['label' => 'Riwayat', 'route' => 'siswa.history.index', 'active' => 'siswa.history.*', 'icon' => 'clock'],
    ['label' => 'Hasil QC', 'route' => 'siswa.quality-controls.index', 'active' => 'siswa.quality-controls.*', 'icon' => 'check'],
    ['label' => 'Evaluasi', 'route' => 'siswa.evaluations.index', 'active' => 'siswa.evaluations.*', 'icon' => 'check'],
],
            'guru' => [
                ['label' => 'Dashboard', 'route' => 'guru.dashboard', 'active' => 'guru.dashboard', 'icon' => 'home'],
                ['label' => 'Produk', 'route' => 'guru.products.index', 'active' => 'guru.products.*', 'icon' => 'box'],
                ['label' => 'Pesanan', 'route' => 'guru.orders.index', 'active' => 'guru.orders.*', 'icon' => 'cart'],
                ['label' => 'Produksi', 'route' => 'guru.productions.index', 'active' => 'guru.productions.*', 'icon' => 'settings'],
                ['label' => 'Penugasan Siswa', 'route' => 'guru.production-students.index', 'active' => 'guru.production-students.*', 'icon' => 'users'],
                ['label' => 'Quality Control', 'route' => 'guru.quality-controls.index', 'active' => 'guru.quality-controls.*', 'icon' => 'check'],
                ['label' => 'Evaluasi', 'route' => 'guru.evaluations.index', 'active' => 'guru.evaluations.*', 'icon' => 'clipboard'],
            ],
            default => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home'],
            ],
        };
    @endphp

    {{-- DESKTOP SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 hidden flex-col border-r border-gray-100 bg-white shadow-sm transition-all duration-300 ease-in-out lg:flex"
        :class="sidebarOpen ? 'w-[250px]' : 'w-[88px]'"
    >

        {{-- LOGO DAN TOMBOL CIUTKAN --}}
        <div
            class="flex h-[80px] shrink-0 items-center border-b border-gray-100 transition-all duration-300"
            :class="sidebarOpen ? 'justify-between px-5' : 'flex-col justify-center gap-1 px-2'"
        >
            <a href="{{ route($dashboardRoute) }}"
                class="group flex shrink-0 items-center gap-3"
                :class="sidebarOpen ? '' : 'justify-center'">

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-green-700 text-white shadow-lg shadow-emerald-200/60 transition duration-300 group-hover:scale-105">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 13v4.5c3.3 2.2 6.7 2.2 10 0V13M21 11v6" />
                    </svg>
                </div>

                <div x-show="sidebarOpen" x-transition class="min-w-0">
                    <h1 class="text-lg font-extrabold tracking-tight text-gray-900">
                        TEFA<span class="text-emerald-600">.</span>
                    </h1>
                    <p class="whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.18em] text-gray-400">
                        Teaching Factory
                    </p>
                </div>
            </a>

            <button
                type="button"
                @click="sidebarOpen = !sidebarOpen"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-400 transition-all duration-200 hover:bg-emerald-50 hover:text-emerald-700"
                :aria-label="sidebarOpen ? 'Ciutkan sidebar' : 'Perlebar sidebar'"
                :title="sidebarOpen ? 'Ciutkan sidebar' : 'Perlebar sidebar'"
            >
                <svg class="h-5 w-5 transition-transform duration-300"
                    :class="sidebarOpen ? '' : 'rotate-180'"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20 18-6-6 6-6" />
                </svg>
            </button>
        </div>

        {{-- INFORMASI PENGGUNA --}}
        <div
            x-show="sidebarOpen"
            x-transition
            class="mx-4 mt-5 shrink-0 rounded-2xl bg-gradient-to-r from-emerald-600 to-green-700 p-4 text-white"
        >
            <p class="text-xs font-medium text-emerald-100">Selamat datang,</p>
            <p class="mt-1 truncate text-sm font-bold">{{ $user->name }}</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold capitalize">
                {{ $user->role }}
            </span>
        </div>

        {{-- MENU SIDEBAR --}}
        <div class="flex-1 overflow-y-auto px-3 py-5">

            <p
                x-show="sidebarOpen"
                x-transition
                class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-gray-400"
            >
                Menu Utama
            </p>

            <div class="space-y-1">

                @foreach ($menus as $menu)
                    <a
                        href="{{ route($menu['route']) }}"
                        title="{{ $menu['label'] }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl py-3 text-sm transition-all duration-200',
                            'bg-emerald-50 font-bold text-emerald-700' => request()->routeIs($menu['active']),
                            'font-medium text-gray-600 hover:bg-emerald-50 hover:text-emerald-700' => !request()->routeIs($menu['active']),
                        ])
                        :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                    >

                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">

                            @switch($menu['icon'])
                                @case('home')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10z" />
                                    @break

                                @case('list')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                    @break

                                @case('chart')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9m4 6V5" />
                                    @break

                                @case('clock')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                                    @break

                                @case('box')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    @break

                                @case('cart')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3h2l2.4 12.5a2 2 0 0 0 2 1.5h8.8a2 2 0 0 0 2-1.5L22 8H6M10 21h.01M18 21h.01" />
                                    @break

                                @case('settings')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z" />
                                    @break

                                @case('users')
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                    @break

                                @default
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m9 12 2 2 4-4m5-3v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z" />
                            @endswitch

                        </svg>

                        <span x-show="sidebarOpen" x-transition class="whitespace-nowrap">
                            {{ $menu['label'] }}
                        </span>
                    </a>
                @endforeach

            </div>
        </div>

        {{-- PROFIL DAN LOGOUT --}}
        <div class="shrink-0 border-t border-gray-100 p-3">

            <a
                href="{{ route('profile.edit') }}"
                title="Profil Saya"
                class="mb-2 flex items-center gap-3 rounded-xl py-3 text-sm font-semibold text-gray-600 transition hover:bg-emerald-50 hover:text-emerald-700"
                :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
            >
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 font-bold uppercase text-emerald-700">
                    {{ substr($user->name, 0, 1) }}
                </div>

                <div x-show="sidebarOpen" x-transition class="min-w-0 flex-1">
                    <p class="truncate font-bold text-gray-800">{{ $user->name }}</p>
                    <p class="text-xs font-medium text-gray-400">Profil Saya</p>
                </div>

                <svg x-show="sidebarOpen" x-transition class="h-4 w-4 shrink-0 text-gray-400"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                </svg>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    title="Keluar"
                    class="flex w-full items-center gap-3 rounded-xl py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
                    :class="sidebarOpen ? 'justify-start px-3' : 'justify-center px-0'"
                >
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0-4-4m4 4H7m6 4v1a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1" />
                    </svg>

                    <span x-show="sidebarOpen" x-transition class="whitespace-nowrap">
                        Keluar
                    </span>
                </button>
            </form>
        </div>
    </aside>

    {{-- DESKTOP TOPBAR --}}
    <header
        class="fixed right-0 top-0 z-30 hidden h-14 items-center justify-between border-b border-gray-100 bg-white px-6 transition-all duration-300 ease-in-out lg:flex"
        :class="sidebarOpen ? 'left-[250px]' : 'left-[88px]'"
    >

        {{-- PENCARIAN --}}
        <div class="flex w-full max-w-[420px] items-center">
            <div class="flex h-9 w-full items-center gap-3 rounded-xl bg-[#F4F5F7] px-3">
                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="m16 16 4 4" />
                </svg>

                <input
                    type="search"
                    placeholder="Cari tugas atau pesanan..."
                    class="h-full min-w-0 flex-1 border-0 bg-transparent p-0 text-xs text-gray-600 placeholder:text-gray-400 focus:ring-0"
                >

                <span class="rounded border border-gray-200 bg-white px-2 py-0.5 text-[10px] text-gray-400">
                    Ctrl K
                </span>
            </div>
        </div>

        {{-- AKSI DAN PROFIL --}}
        <div class="ml-6 flex h-full shrink-0 items-center gap-5">

            <div class="relative flex h-9 w-9 items-center justify-center rounded-lg text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
                </svg>
                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full border-2 border-white bg-emerald-500"></span>
            </div>

            <div class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-500">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.7">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.5 9a2.5 2.5 0 1 1 4.3 1.7c-1.1 1-1.8 1.3-1.8 2.8M12 17h.01" />
                </svg>
            </div>

            <div class="h-8 w-px bg-gray-200"></div>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 transition hover:opacity-80">
                <div class="text-right">
                    <p class="text-xs font-bold text-gray-800">{{ $user->name }}</p>
                    <p class="mt-0.5 text-[10px] text-gray-400">
                        {{ $user->role === 'siswa' ? 'Siswa Produksi TEFA' : ($user->role === 'guru' ? 'Guru TEFA' : 'Administrator TEFA') }}
                    </p>
                </div>

                <div class="relative flex h-9 w-9 items-center justify-center rounded-full border-2 border-emerald-100 bg-emerald-50 text-sm font-bold uppercase text-emerald-700">
                    {{ substr($user->name, 0, 1) }}
                    <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-white bg-emerald-500"></span>
                </div>
            </a>
        </div>
    </header>

    {{-- MOBILE HEADER --}}
    <div class="fixed inset-x-0 top-0 z-40 flex h-16 items-center justify-between border-b border-gray-100 bg-white px-4 shadow-sm lg:hidden">

        <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-green-700 text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.5L3 11l9 4.5 9-4.5-9-4.5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 13v4.5c3.3 2.2 6.7 2.2 10 0V13M21 11v6" />
                </svg>
            </div>

            <div>
                <h1 class="text-lg font-extrabold text-gray-900">
                    TEFA<span class="text-emerald-600">.</span>
                </h1>
                <p class="-mt-1 text-[9px] font-semibold uppercase tracking-widest text-gray-400">
                    Teaching Factory
                </p>
            </div>
        </a>

        <button
            type="button"
            @click="open = !open"
            class="flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 transition hover:bg-emerald-50 hover:text-emerald-700"
            aria-label="Buka menu"
        >
            <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>

            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- MOBILE NAVIGATION --}}
    <div
        x-show="open"
        x-cloak
        x-transition
        @click.outside="open = false"
        class="fixed inset-x-0 top-16 z-50 max-h-[calc(100vh-4rem)] overflow-y-auto border-t border-gray-100 bg-white px-4 pb-5 pt-4 shadow-xl lg:hidden"
    >

        <div class="mb-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-green-700 p-4 text-white">
            <p class="text-xs font-medium text-emerald-100">Selamat datang,</p>
            <p class="mt-1 truncate text-lg font-bold">{{ $user->name }}</p>
            <span class="mt-2 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold capitalize">
                {{ $user->role }}
            </span>
        </div>

        <div class="space-y-1">
            @foreach ($menus as $menu)
                <x-responsive-nav-link
                    :href="route($menu['route'])"
                    :active="request()->routeIs($menu['active'])"
                >
                    {{ $menu['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="mt-4 border-t border-gray-100 pt-4">
            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-gray-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                Profil Saya
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="mt-1 flex w-full items-center rounded-xl px-3 py-3 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50">
                    Keluar
                </button>
            </form>
        </div>
    </div>

</nav>
