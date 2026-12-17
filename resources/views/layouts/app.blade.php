<!DOCTYPE html>
<html lang="id" class="h-full">
@php
    $site ??= \App\Models\SiteSetting::current();
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4338ca">
    <link rel="icon" type="image/png" href="{{ $site->faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Panel Admin') &middot; {{ $site->site_name }}</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-100">
<div class="min-h-full lg:flex">
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-slate-200 bg-white px-3 py-5 transition-transform duration-200 lg:static lg:translate-x-0">
        <div class="mb-6 flex items-center gap-2.5 px-2">
            <img src="{{ $site->logoUrl() }}"
                 alt="Logo {{ $site->site_name }}"
                 class="h-10 w-10 shrink-0 rounded-full bg-white object-contain shadow-sm ring-1 ring-slate-900/10 dark:ring-white/15">
            <div class="leading-tight">
                <p class="text-sm font-bold text-slate-900">{{ $site->site_name }}</p>
                <p class="text-xs text-slate-500">Panel Pengelola</p>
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
            <a href="{{ route('projector.dashboard') }}" target="_blank" rel="noopener" class="nav-link">
                Layar Proyektor <span class="ml-auto text-xs text-slate-400" aria-hidden="true">&#8599;</span>
            </a>

            @if (auth()->user()->isSuperadmin())
                <p class="px-3 pb-1 pt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Superadmin</p>
                <a href="{{ route('superadmin.admins.index') }}" class="nav-link {{ request()->routeIs('superadmin.admins.*') ? 'nav-link-active' : '' }}">Kelola Admin</a>
                <a href="{{ route('superadmin.settings.edit') }}" class="nav-link {{ request()->routeIs('superadmin.settings.*') ? 'nav-link-active' : '' }}">Pengaturan Pemilihan</a>
                <a href="{{ route('superadmin.audit.index') }}" class="nav-link {{ request()->routeIs('superadmin.audit.*') ? 'nav-link-active' : '' }}">Catatan Audit</a>
                <a href="{{ route('superadmin.report.index') }}" class="nav-link {{ request()->routeIs('superadmin.report.*') ? 'nav-link-active' : '' }}">Laporan Hasil</a>
            @endif
        </nav>

        <div class="mt-auto hidden pt-6 lg:block">
            <div class="rounded-xl bg-slate-50 p-3 text-xs leading-relaxed text-slate-500">
                <p class="font-semibold text-slate-700">{{ $site->site_name }}</p>
                <p class="mt-0.5">Pilihan pemilih bersifat rahasia dan tidak pernah dicatat di catatan audit.</p>
            </div>
        </div>
    </aside>

    <div id="backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    <div class="flex min-h-dvh w-full flex-col">
        <header class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90 lg:px-8">
            <div class="flex items-center gap-3">
                <button id="menu-toggle" type="button"
                        class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 lg:hidden"
                        aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">&#9776;</button>
                <a href="{{ route('admin.profile.edit') }}" class="group rounded-lg px-2 py-1 transition hover:bg-slate-100 dark:hover:bg-slate-800" title="Buka Profil Saya">
                    <p class="text-sm font-semibold text-slate-900 group-hover:text-indigo-600 dark:group-hover:text-indigo-300">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->role === 'superadmin' ? 'Superadmin' : 'Admin' }}</p>
                </a>
            </div>

            <div class="flex items-center gap-2">
                @if (auth()->user()->isSuperadmin())
                    <a href="{{ route('superadmin.report.index') }}" class="hidden text-xs font-semibold text-indigo-600 hover:text-indigo-800 sm:block dark:text-indigo-300 dark:hover:text-indigo-200">Laporan</a>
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
