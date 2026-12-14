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
    <title>@yield('title', 'E-Voting') &middot; {{ $site->site_name }}</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100">
<div class="min-h-dvh bg-gradient-to-b from-indigo-600 via-indigo-600 to-slate-100 pb-10">
    <header class="mx-auto flex w-full max-w-3xl items-center justify-between gap-3 px-4 pb-4 pt-5 sm:px-6">
        <div class="flex min-w-0 items-center gap-3">
            <img src="{{ $site->logoUrl() }}"
                 alt="Logo {{ $site->site_name }}"
                 class="h-11 w-11 shrink-0 rounded-full bg-white object-contain shadow-md ring-2 ring-white/25">
            <div class="min-w-0">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-indigo-200">{{ $site->site_name }}</p>
                <h1 class="text-[15px] font-bold leading-snug text-white sm:text-base">{{ $settings->election_title ?? $site->site_name }}</h1>
            </div>
        </div>
        @auth
            <div class="flex shrink-0 items-center gap-2">
                @include('partials.theme-toggle', ['class' => 'border-white/30 bg-white/10 text-white backdrop-blur hover:bg-white/20'])
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-xl border border-white/30 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        Keluar
                    </button>
                </form>
            </div>
        @endauth
    </header>

    <div class="mx-auto w-full max-w-3xl px-4 sm:px-6">
        @include('partials.flash')

        <main>
            @yield('content')
        </main>

        <footer class="mt-8 text-center text-xs text-slate-500">
            {{ $site->site_name }} &middot; {{ now()->translatedFormat('d F Y') }}
        </footer>
    </div>
</div>
@stack('scripts')
</body>
</html>
