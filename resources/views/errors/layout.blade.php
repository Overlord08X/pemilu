@php
    $statusCode = (int) ($code ?? (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500));
    $tone = $tone ?? match (true) {
        in_array($statusCode, [401, 403], true) => 'rose',
        in_array($statusCode, [405, 413, 419, 429], true) => 'amber',
        $statusCode >= 500 => 'rose',
        default => 'gold',
    };

    $toneStyles = match ($tone) {
        'rose' => [
            'accent' => 'from-rose-600 via-[#b97a26] to-[#d7a764]',
            'badge' => 'bg-rose-100 text-rose-800 ring-1 ring-rose-200/80 dark:bg-rose-500/15 dark:text-rose-300 dark:ring-rose-500/30',
            'iconWrap' => 'bg-rose-50 text-rose-700 ring-8 ring-rose-50/70 dark:bg-rose-500/15 dark:text-rose-400 dark:ring-rose-500/10',
            'bar' => 'bg-rose-600',
        ],
        'amber' => [
            'accent' => 'from-[#8c5a26] via-[#d7a764] to-[#f4c586]',
            'badge' => 'bg-amber-100 text-amber-900 ring-1 ring-[#c8964e]/45 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30',
            'iconWrap' => 'bg-[#faf1e1] text-[#9a5b13] ring-8 ring-[#faf1e1]/70 dark:bg-[#d7a764]/15 dark:text-[#f4c586] dark:ring-[#d7a764]/10',
            'bar' => 'bg-[#c78d42]',
        ],
        default => [
            'accent' => 'from-[#6e3d16] via-[#b97a26] to-[#f4c586]',
            'badge' => 'bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45 dark:bg-[#d7a764]/20 dark:text-[#fae2a8] dark:ring-[#d7a764]/35',
            'iconWrap' => 'bg-[#faf1e1] text-[#8c5a26] ring-8 ring-[#faf1e1]/70 dark:bg-[#d7a764]/15 dark:text-[#f4c586] dark:ring-[#d7a764]/10',
            'bar' => 'bg-[#9a5b13]',
        ],
    };

    try {
        $site = \App\Models\SiteSetting::current();
        $siteName = $site->site_name;
        $logoUrl = $site->logoUrl();
        $faviconUrl = $site->faviconUrl();
    } catch (\Throwable) {
        $siteName = \App\Models\SiteSetting::DEFAULT_SITE_NAME;
        $logoUrl = asset('favicon.png');
        $faviconUrl = asset('favicon.png');
    }

    try {
        $homeUrl = route('home');
    } catch (\Throwable) {
        $homeUrl = '/';
    }

    try {
        $dashboardUrl = route('public.dashboard');
    } catch (\Throwable) {
        $dashboardUrl = '/dashboard';
    }

    $redirectSeconds = max(3, (int) ($seconds ?? 8));
    $showDashboardLink = $showDashboard ?? ($statusCode < 500 && $statusCode !== 503);
    $showReloadButton = $showReload ?? ($statusCode >= 500 || in_array($statusCode, [419, 429], true));
    $hasViteBuild = file_exists(public_path('build/manifest.json'));
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#381c0a">
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>{{ $title ?? 'Halaman Tidak Tersedia' }} &middot; {{ $siteName }}</title>
    @include('partials.theme-script')
    @if ($hasViteBuild)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            body{margin:0;font-family:Inter,ui-sans-serif,system-ui,sans-serif;background:linear-gradient(160deg,#fdfaf4,#f0dfc4);color:#2b1608}
            .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;width:100%;padding:.75rem 1rem;border-radius:.75rem;background:linear-gradient(135deg,#6e3d16,#9a5b13);color:#fff;font-weight:600;text-decoration:none}
            .btn-secondary{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;width:100%;padding:.75rem 1rem;border-radius:.75rem;border:1px solid rgba(200,150,78,.6);background:#faf1e1;color:#4a2810;font-weight:600;text-decoration:none}
        </style>
    @endif
</head>
<body class="min-h-full bg-[#281305] text-[#2b1608] antialiased dark:text-[#f4e4c7]">
<div class="{{ $hasViteBuild ? 'batik-shell' : '' }} relative flex min-h-dvh w-full flex-col justify-between overflow-x-clip">
    @if ($hasViteBuild)
        @include('partials.batik-frame', ['uid' => 'err'])
    @endif

    <div class="absolute z-30" style="top: calc(var(--frame-top, 0px) + 12px); right: calc(var(--frame-side, 0px) + 12px);">
        @include('partials.theme-toggle')
    </div>

    <main class="{{ $hasViteBuild ? 'batik-content' : 'px-4 py-10' }} relative z-30 flex w-full flex-1 flex-col items-center justify-center">
        <div class="w-full max-w-md">
            <div class="mb-5 w-full text-center">
            <a href="{{ $homeUrl }}" class="inline-block rounded-full focus-visible:outline-none">
                <img src="{{ $logoUrl }}"
                     alt="Logo {{ $siteName }}"
                     onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';"
                     class="mx-auto mb-3 h-16 w-16 rounded-full bg-white object-contain p-1 shadow-[0_8px_24px_rgba(53,28,10,0.16)] ring-2 ring-[#c8964e]/75 dark:shadow-black/50 dark:ring-[#d7a764]/60">
            </a>
            <p class="text-sm font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8] sm:text-base">{{ $siteName }}</p>
            <p class="mt-0.5 text-xs text-[#6e4e35] dark:text-[#d9bd93]">{{ $subtitle ?? 'Pemilihan daring yang aman dan rahasia.' }}</p>
        </div>

        <section class="relative w-full overflow-hidden rounded-3xl border border-[#c8964e]/55 bg-[#fffdf9]/95 shadow-[0_20px_55px_rgba(53,28,10,0.12)] dark:border-[#d7a764]/30 dark:bg-[#1f1007]/95 dark:shadow-black/50">
            <div class="h-1.5 w-full bg-gradient-to-r {{ $toneStyles['accent'] }}"></div>

            <div class="p-6 text-center sm:p-8">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl {{ $toneStyles['iconWrap'] }}">
                    @switch($icon ?? 'shield')
                        @case('compass')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                            </svg>
                            @break
                        @case('clock')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            @break
                        @case('gauge')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 14l4-4"/>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"/>
                            </svg>
                            @break
                        @case('server')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="8" x="2" y="2" rx="2" ry="2"/>
                                <rect width="20" height="8" x="2" y="14" rx="2" ry="2"/>
                                <line x1="6" x2="6.01" y1="6" y2="6"/>
                                <line x1="6" x2="6.01" y1="18" y2="18"/>
                            </svg>
                            @break
                        @case('upload')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" x2="12" y1="3" y2="15"/>
                            </svg>
                            @break
                        @default
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                                <path d="M12 8v4"/>
                                <path d="M12 16h.01"/>
                            </svg>
                    @endswitch
                </div>

                <div class="mt-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-mono text-xs font-semibold uppercase tracking-wide {{ $toneStyles['badge'] }}">
                        HTTP {{ $statusCode }} &middot; {{ $badge ?? 'Pemberitahuan' }}
                    </span>
                </div>

                <h1 class="mt-3.5 text-xl font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8] sm:text-2xl">
                    {{ $title ?? 'Terjadi Kendala' }}
                </h1>

                <p class="mt-2.5 text-sm leading-relaxed text-[#4a2810] dark:text-[#eedbc0]">
                    {{ $message ?? 'Permintaan tidak dapat diproses saat ini.' }}
                </p>

                @if (! empty($hint))
                    <p class="mt-2 text-xs leading-relaxed text-[#6e4e35] dark:text-[#bfa177]">
                        {{ $hint }}
                    </p>
                @endif

                <div class="mt-5 rounded-2xl border border-[#c8964e]/40 bg-[#faf1e1]/80 p-3.5 text-left dark:border-[#d7a764]/25 dark:bg-[#29160a]" data-redirect-box>
                    <div class="flex items-center justify-between gap-3 text-xs">
                        <span class="text-[#6e4e35] dark:text-[#dfcaa6]" data-redirect-active>
                            Mengalihkan ke halaman utama dalam <strong class="font-bold tabular-nums text-[#2b1608] dark:text-[#fae2a8]" data-countdown>{{ $redirectSeconds }}</strong> detik&hellip;
                        </span>
                        <span class="hidden text-[#6e4e35] dark:text-[#bfa177]" data-redirect-paused>
                            Pengalihan otomatis dijeda.
                        </span>
                        <button type="button" data-toggle-redirect
                                class="shrink-0 font-semibold text-[#8c5a26] hover:text-[#4a2810] dark:text-[#f4c586] dark:hover:text-[#fae2a8]">
                            Batalkan
                        </button>
                    </div>
                    <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-[#eadbc3] dark:bg-[#3a1f0d]">
                        <div class="h-full rounded-full transition-[width] duration-1000 ease-linear {{ $toneStyles['bar'] }}"
                             style="width: 100%;" data-progress-bar></div>
                    </div>
                </div>

                <div class="mt-6 space-y-2.5">
                    <a href="{{ $homeUrl }}" class="btn-primary w-full">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span>Kembali ke Halaman Utama</span>
                    </a>

                    @if ($showDashboardLink || $showReloadButton)
                        <div class="grid gap-2.5 {{ ($showDashboardLink && $showReloadButton) ? 'sm:grid-cols-2' : '' }}">
                            @if ($showDashboardLink)
                                <a href="{{ $dashboardUrl }}" class="btn-secondary w-full">
                                    Lihat Dashboard
                                </a>
                            @endif
                            @if ($showReloadButton)
                                <button type="button" onclick="window.location.reload()" class="btn-secondary w-full">
                                    Muat Ulang
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

            <p class="mt-5 text-center text-xs font-medium text-[#7b5839] dark:text-[#bfa177]">
                &copy; {{ now()->year }} {{ $siteName }}
            </p>
        </div>
    </main>
</div>

<script>
    (() => {
        const homeUrl = @json($homeUrl);
        const total = {{ $redirectSeconds }};
        let remaining = total;
        let paused = false;

        const countdownEl = document.querySelector('[data-countdown]');
        const activeLabelEl = document.querySelector('[data-redirect-active]');
        const pausedLabelEl = document.querySelector('[data-redirect-paused]');
        const barEl = document.querySelector('[data-progress-bar]');
        const toggleBtn = document.querySelector('[data-toggle-redirect]');

        if (!countdownEl || !activeLabelEl || !pausedLabelEl || !barEl || !toggleBtn) return;

        const updateBar = () => {
            barEl.style.width = `${Math.max(0, (remaining / total) * 100)}%`;
        };

        window.requestAnimationFrame(updateBar);

        const tick = () => {
            if (paused) return;
            remaining -= 1;
            if (remaining <= 0) {
                countdownEl.textContent = '0';
                barEl.style.width = '0%';
                window.location.replace(homeUrl);
                return;
            }
            countdownEl.textContent = String(remaining);
            updateBar();
        };

        const timer = window.setInterval(tick, 1000);

        toggleBtn.addEventListener('click', () => {
            paused = !paused;
            activeLabelEl.classList.toggle('hidden', paused);
            pausedLabelEl.classList.toggle('hidden', !paused);
            toggleBtn.textContent = paused ? 'Lanjutkan' : 'Batalkan';
        });

        window.addEventListener('beforeunload', () => window.clearInterval(timer));
    })();
</script>
</body>
</html>
