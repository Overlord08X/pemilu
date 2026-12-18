<!DOCTYPE html>
<html lang="id" class="h-full">
@php
    $site ??= \App\Models\SiteSetting::current();
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#381c0a">
    <link rel="icon" type="image/png" href="{{ $site->faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Panel Admin') &middot; {{ $site->site_name }}</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="batik-canvas min-h-full text-[#2b1608] dark:text-[#f4e4c7]">
<div class="batik-bevel-top fixed inset-x-0 top-0 z-50"></div>

<div class="min-h-full lg:flex">
    <aside id="sidebar"
           class="batik-espresso-left fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-[#c8964e]/40 px-3 py-5 transition-transform duration-200 lg:static lg:translate-x-0">
        <div class="mb-6 flex items-center gap-2.5 border-b border-[#d7a764]/20 px-2 pb-4">
            <img src="{{ $site->logoUrl() }}"
                 alt="Logo {{ $site->site_name }}"
                 class="h-10 w-10 shrink-0 rounded-full bg-white object-contain p-0.5 shadow-sm ring-2 ring-[#d7a764]/70">
            <div class="leading-tight">
                <p class="text-sm font-bold text-[#fae2a8]">{{ $site->site_name }}</p>
                <p class="text-[11px] font-medium uppercase tracking-wider text-[#d7a764]/80">Panel Pengelola</p>
            </div>
        </div>

        <nav class="space-y-1" aria-label="Navigasi utama">
            <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">Dasbor</a>
            <a href="{{ route('admin.candidates.index') }}" @if (request()->routeIs('admin.candidates.*')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('admin.candidates.*') ? 'nav-link-active' : '' }}">Kandidat</a>
            <a href="{{ route('admin.voters.index') }}" @if (request()->routeIs('admin.voters.*')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('admin.voters.*') ? 'nav-link-active' : '' }}">Pemilih</a>
            <a href="{{ route('admin.site.edit') }}" @if (request()->routeIs('admin.site.*')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('admin.site.*') ? 'nav-link-active' : '' }}">Tampilan Situs</a>
            <a href="{{ route('admin.profile.edit') }}" @if (request()->routeIs('admin.profile.*')) aria-current="page" @endif
               class="nav-link {{ request()->routeIs('admin.profile.*') ? 'nav-link-active' : '' }}">Profil Saya</a>
            <a href="{{ route('public.dashboard') }}" target="_blank" rel="noopener" class="nav-link">
                Layar Publik <span class="ml-auto text-xs text-[#d7a764]/80" aria-hidden="true">&#8599;</span>
            </a>

            @if (auth()->user()->isSuperadmin())
                <p class="px-3 pb-1 pt-5 text-[11px] font-bold uppercase tracking-[0.16em] text-[#d7a764]/75">Superadmin</p>
                <a href="{{ route('superadmin.admins.index') }}" class="nav-link {{ request()->routeIs('superadmin.admins.*') ? 'nav-link-active' : '' }}">Kelola Admin</a>
                <a href="{{ route('superadmin.settings.edit') }}" class="nav-link {{ request()->routeIs('superadmin.settings.*') ? 'nav-link-active' : '' }}">Pengaturan Pemilihan</a>
                <a href="{{ route('superadmin.audit.index') }}" class="nav-link {{ request()->routeIs('superadmin.audit.*') ? 'nav-link-active' : '' }}">Catatan Audit</a>
                <a href="{{ route('superadmin.report.index') }}" class="nav-link {{ request()->routeIs('superadmin.report.*') ? 'nav-link-active' : '' }}">Laporan Hasil</a>
            @endif
        </nav>

        <div class="mt-auto hidden pt-6 lg:block">
            <div class="rounded-xl border border-[#d7a764]/25 bg-[#1b0d05]/65 p-3 text-xs leading-relaxed text-[#d9bd93]/85">
                <p class="font-semibold text-[#fae2a8]">{{ $site->site_name }}</p>
                <p class="mt-0.5">Pilihan pemilih bersifat rahasia dan tidak pernah dicatat di catatan audit.</p>
            </div>
        </div>
    </aside>

    <div id="backdrop" class="fixed inset-0 z-30 hidden bg-[#140903]/65 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    <div class="flex min-h-dvh w-full flex-col">
        <header class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-[#c8964e]/45 bg-[#fffdf9]/90 px-4 py-3 backdrop-blur dark:border-[#d7a764]/25 dark:bg-[#1f1007]/90 lg:px-8">
            <div class="flex items-center gap-3">
                <button id="menu-toggle" type="button"
                        class="rounded-xl border border-[#c8964e]/60 bg-[#faf1e1] px-3 py-2 text-sm text-[#4a2810] transition hover:bg-[#f2e2c4] dark:border-[#d7a764]/35 dark:bg-[#2a1508] dark:text-[#eed09d] dark:hover:bg-[#381c0a] lg:hidden"
                        aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">&#9776;</button>
                <a href="{{ route('admin.profile.edit') }}" class="group rounded-lg px-2 py-1 transition hover:bg-[#faf1e1] dark:hover:bg-[#2a1508]" title="Buka Profil Saya">
                    <p class="text-sm font-bold text-[#2b1608] group-hover:text-[#9a5b13] dark:text-[#faeed7] dark:group-hover:text-[#f4c586]">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-[#6e4e35] dark:text-[#bfa177]">{{ auth()->user()->role === 'superadmin' ? 'Superadmin' : 'Admin' }}</p>
                </a>
            </div>

            <div class="flex items-center gap-2">
                @if (auth()->user()->isSuperadmin())
                    <a href="{{ route('superadmin.report.index') }}" class="hidden text-xs font-semibold text-[#8c5a26] hover:text-[#4a2810] sm:block dark:text-[#f4c586] dark:hover:text-[#fae2a8]">Laporan</a>
                @endif
                @include('partials.theme-toggle')
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary btn-sm">Keluar</button>
                </form>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 lg:px-8">
            <div class="mx-auto w-full max-w-5xl">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    const toggle = document.getElementById('menu-toggle');

    const setSidebar = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        toggle?.setAttribute('aria-expanded', String(open));
    };

    toggle?.addEventListener('click', () => setSidebar(sidebar.classList.contains('-translate-x-full')));
    backdrop?.addEventListener('click', () => setSidebar(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setSidebar(false);
    });
</script>
@stack('scripts')
</body>
</html>
