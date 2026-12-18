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
    <title>@yield('title', 'E-Voting') &middot; {{ $site->site_name }}</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#281305] text-[#2b1608] antialiased dark:text-[#f4e4c7]">
<div class="batik-shell relative flex min-h-dvh w-full flex-col justify-between overflow-x-clip">
    @include('partials.batik-frame', ['uid' => 'voter'])

    <div class="batik-content relative z-30 flex w-full flex-1 flex-col">
        <div class="mx-auto flex w-full max-w-4xl flex-1 flex-col justify-between gap-4">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-[#c8964e]/45 pb-3 dark:border-[#d7a764]/25">
                <div class="flex min-w-0 items-center gap-3">
                    <img src="{{ $site->logoUrl() }}"
                         alt="Logo {{ $site->site_name }}"
                         class="h-11 w-11 shrink-0 rounded-full bg-white object-contain p-0.5 shadow-sm ring-2 ring-[#c8964e]/75">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#8c5a26] dark:text-[#d7a764]">{{ $site->site_name }}</p>
                        <h1 class="text-[15px] font-extrabold leading-snug text-[#2b1608] dark:text-[#fae2a8] sm:text-lg">{{ $settings->election_title ?? $site->site_name }}</h1>
                    </div>
                </div>
                @auth
                    <div class="flex shrink-0 items-center gap-2">
                        @if ($settings?->show_live_results ?? false)
                            <a href="{{ route('public.dashboard') }}" target="_blank" rel="noopener"
                               class="btn-secondary btn-sm min-h-[40px] px-3">
                                Layar Live
                            </a>
                        @endif
                        @include('partials.theme-toggle')
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-secondary btn-sm min-h-[40px] px-3.5">
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth
            </header>

            <div class="w-full flex-1">
                @include('partials.flash')

                <main>
                    @yield('content')
                </main>
            </div>

            <footer class="border-t border-[#c8964e]/35 pt-3 text-center text-xs text-[#6e4e35] dark:border-[#d7a764]/20 dark:text-[#bfa177] sm:mx-[calc(var(--u)*1.2)]">
                {{ $site->site_name }} &middot; {{ now()->translatedFormat('d F Y') }}
            </footer>
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
