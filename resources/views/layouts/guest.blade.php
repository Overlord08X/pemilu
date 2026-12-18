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
    <title>@yield('title', 'Masuk') &middot; {{ $site->site_name }}</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#281305] text-[#2b1608] antialiased dark:text-[#f4e4c7]">
<div class="batik-shell relative flex min-h-dvh w-full flex-col justify-between overflow-x-clip">
    @include('partials.batik-frame', ['uid' => 'guest'])

    <div class="absolute z-40" style="top: calc(var(--frame-top) + 12px); right: calc(var(--frame-side) + 12px);">
        @include('partials.theme-toggle')
    </div>

    <main class="batik-content relative z-30 flex w-full flex-1 flex-col items-center justify-center">
        <div class="w-full max-w-md">
            <div class="mb-5 w-full text-center">
                <img src="{{ $site->logoUrl() }}"
                     alt="Logo {{ $site->site_name }}"
                     class="mx-auto mb-3.5 h-20 w-20 rounded-full bg-white object-contain p-1 shadow-[0_8px_24px_rgba(53,28,10,0.16)] ring-2 ring-[#c8964e]/75 dark:shadow-black/50 dark:ring-[#d7a764]/60">
                <h1 class="text-xl font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8] sm:text-2xl">{{ $site->site_name }}</h1>
                <p class="mx-auto mt-1.5 max-w-sm text-sm text-[#6e4e35] dark:text-[#d9bd93]">@yield('subtitle', 'Pemilihan daring yang aman dan rahasia.')</p>
            </div>

            <div class="w-full rounded-3xl border border-[#c8964e]/55 bg-[#fffdf9]/95 p-6 shadow-[0_20px_55px_rgba(53,28,10,0.12)] dark:border-[#d7a764]/30 dark:bg-[#1f1007]/95 dark:shadow-black/50 sm:p-8">
                @include('partials.flash', ['skipErrors' => $__env->hasSection('inline-errors')])
                @yield('content')
            </div>

            <p class="mt-5 text-center text-xs font-medium text-[#7b5839] dark:text-[#bfa177]">
                &copy; {{ now()->year }} {{ $site->site_name }}
            </p>
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
