<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4338ca">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Masuk') &middot; {{ config('app.name') }}</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 dark:bg-slate-950">
<div class="relative flex min-h-dvh items-center justify-center overflow-hidden px-4 py-10">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
        <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-indigo-400/30 blur-3xl dark:bg-indigo-600/40"></div>
        <div class="absolute -bottom-32 -right-16 h-80 w-80 rounded-full bg-emerald-300/30 blur-3xl dark:bg-emerald-500/20"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(99,102,241,0.18),transparent_60%)] dark:bg-[radial-gradient(ellipse_at_top,rgba(49,46,129,0.55),transparent_60%)]"></div>
    </div>

    <div class="absolute right-4 top-4">
        @include('partials.theme-toggle')
    </div>

    <div class="relative w-full max-w-md">
        <div class="mb-6 text-center">
            <img src="{{ \Illuminate\Support\Facades\Vite::asset('resources/assets/logo-kpu.png') }}"
                 alt="Logo {{ config('app.name') }}"
                 class="mx-auto mb-4 h-20 w-20 rounded-full bg-white object-contain shadow-lg shadow-indigo-600/15 ring-1 ring-slate-900/10 dark:shadow-black/40 dark:ring-white/20">
            <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-2xl">{{ config('app.name') }}</h1>
            <p class="mx-auto mt-1.5 max-w-sm text-sm text-slate-500 dark:text-indigo-200">@yield('subtitle', 'Pemilihan daring yang aman dan rahasia.')</p>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-2xl shadow-slate-900/10 ring-1 ring-slate-900/5 dark:bg-slate-900 dark:shadow-black/40 dark:ring-white/10 sm:p-8">
            @include('partials.flash', ['skipErrors' => $__env->hasSection('inline-errors')])
            @yield('content')
        </div>

        <p class="mt-6 text-center text-xs text-slate-400 dark:text-indigo-200/70">
            &copy; {{ now()->year }} {{ config('app.name') }}
        </p>
    </div>
</div>
@stack('scripts')
</body>
</html>
