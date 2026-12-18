<!DOCTYPE html>
<html lang="id" class="h-full">
@php
    $site ??= \App\Models\SiteSetting::current();
    $frameTl = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-tl.webp');
    $frameTr = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-tr.webp');
    $frameBl = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-bl.webp');
    $frameBr = \Illuminate\Support\Facades\Vite::asset('resources/assets/frame-br.webp');
    $logoKpu = \Illuminate\Support\Facades\Vite::asset('resources/assets/logo-kpu.png');
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#381c0a">
    <link rel="icon" type="image/png" href="{{ $site->faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>Hasil Pemilihan &middot; {{ $settings->election_title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#281305] text-[#2b1608] antialiased">
@php
    $stateLabels = [
        'open' => 'Berlangsung',
        'not_started' => 'Belum Dimulai',
        'ended' => 'Selesai',
        'closed' => 'Ditutup',
    ];
    $stateLabel = $stateLabels[$state] ?? 'Ditutup';
    $topVotes = $published ? (int) $summary['candidates']->max('votes') : 0;
    $confirmed = $published && (bool) ($summary['confirmed'] ?? false);
    $confirmation = $summary['confirmation'] ?? null;
    $candidateCount = $published ? $summary['candidates']->count() : 0;
@endphp

<div class="batik-shell relative flex min-h-dvh w-full flex-col justify-between overflow-x-clip">
    {{-- Bingkai Atas Penuh Layar --}}
    <div aria-hidden="true"
         class="batik-espresso-top pointer-events-none absolute inset-x-0 top-0 z-10 flex select-none items-center justify-center"
         style="height: var(--frame-top);">
        <div class="batik-gold-hairline-h absolute inset-x-0" style="top: 72%; height: 2px;"></div>
        <div class="batik-bevel-top absolute inset-x-0 bottom-0"></div>

        <div class="relative z-30 flex items-center justify-center gap-2 px-3 sm:gap-3 sm:px-[calc(var(--u)*2.55)] lg:gap-4" style="margin-top: -1px;">
            <span class="batik-tagline whitespace-nowrap text-[9px] font-medium uppercase tracking-[0.11em] sm:text-[9.5px] sm:tracking-[0.1em] md:text-[10.5px] md:tracking-[0.13em] lg:text-sm lg:tracking-[0.2em] xl:text-base">
                Integritas Suara Penentu
            </span>
            <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white p-1 shadow-[0_2px_10px_rgba(0,0,0,0.45)] ring-1 ring-[#d7a764]/80 sm:h-10 sm:w-10 lg:h-12 lg:w-12 xl:h-14 xl:w-14">
                <img src="{{ $logoKpu }}" alt="Logo KPU" class="h-full w-full object-contain">
            </span>
            <span class="batik-tagline whitespace-nowrap text-[9px] font-medium uppercase tracking-[0.11em] sm:text-[9.5px] sm:tracking-[0.1em] md:text-[10.5px] md:tracking-[0.13em] lg:text-sm lg:tracking-[0.2em] xl:text-base">
                Masa Depan Bersama
            </span>
        </div>
    </div>

    {{-- Rel Bingkai Kiri Penuh Tinggi --}}
    <div aria-hidden="true"
         class="batik-espresso-left pointer-events-none absolute bottom-0 left-0 top-0 z-10 select-none"
         style="width: var(--frame-side);">
        <div class="batik-bevel-left absolute bottom-0 right-0 top-0"></div>
        <div class="hidden sm:block">
            <div class="batik-gold-hairline-v absolute" style="left: 66.8%; top: calc(var(--u) * 2.9); bottom: calc(var(--u) * 3.4); width: 2px; transform: translateX(-50%);"></div>
            <svg viewBox="0 0 36 140" class="absolute top-1/2 hidden -translate-x-1/2 -translate-y-1/2 sm:block"
                 style="left: 66.8%; width: calc(var(--u) * 0.24);" fill="none">
                <path d="M18 0 L20 26 L30 42 L20 55 L35 70 L20 85 L30 98 L20 114 L18 140 L16 114 L6 98 L16 85 L1 70 L16 55 L6 42 L16 26 Z"
                      fill="url(#spearGoldL)"/>
                <defs>
                    <linearGradient id="spearGoldL" x1="0" y1="0" x2="36" y2="140" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#f6cf86"/>
                        <stop offset="50%" stop-color="#d7a764"/>
                        <stop offset="100%" stop-color="#a86e28"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    {{-- Rel Bingkai Kanan Penuh Tinggi --}}
    <div aria-hidden="true"
         class="batik-espresso-right pointer-events-none absolute bottom-0 right-0 top-0 z-10 select-none"
         style="width: var(--frame-side);">
        <div class="batik-bevel-right absolute bottom-0 left-0 top-0"></div>
        <div class="hidden sm:block">
            <div class="batik-gold-hairline-v absolute" style="right: 66.8%; top: calc(var(--u) * 2.4); bottom: calc(var(--u) * 3.4); width: 2px; transform: translateX(50%);"></div>
            <svg viewBox="0 0 36 140" class="absolute top-1/2 hidden -translate-y-1/2 translate-x-1/2 sm:block"
                 style="right: 66.8%; width: calc(var(--u) * 0.24);" fill="none">
                <path d="M18 0 L20 26 L30 42 L20 55 L35 70 L20 85 L30 98 L20 114 L18 140 L16 114 L6 98 L16 85 L1 70 L16 55 L6 42 L16 26 Z"
                      fill="url(#spearGoldR)"/>
                <defs>
                    <linearGradient id="spearGoldR" x1="0" y1="0" x2="36" y2="140" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#f6cf86"/>
                        <stop offset="50%" stop-color="#d7a764"/>
                        <stop offset="100%" stop-color="#a86e28"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    {{-- Bingkai Bawah Penuh Layar --}}
    <div aria-hidden="true"
         class="batik-espresso-bottom pointer-events-none absolute inset-x-0 bottom-0 z-10 flex select-none items-center justify-center"
         style="height: var(--frame-bot);">
        <div class="batik-bevel-bottom absolute inset-x-0 top-0"></div>
        <div class="batik-gold-hairline-h absolute inset-x-0" style="top: 34%; height: 2px;"></div>
        <svg viewBox="0 0 48 48" class="relative z-20" style="width: clamp(22px, calc(var(--frame-bot) * 0.56), 44px); height: auto; margin-top: -4px;" fill="none">
            <path d="M24 2 L28.5 19.5 L46 24 L28.5 28.5 L24 46 L19.5 28.5 L2 24 L19.5 19.5 Z" fill="#2f1808"/>
            <path d="M24 6 L27.8 20.2 L42 24 L27.8 27.8 L24 42 L20.2 27.8 L6 24 L20.2 20.2 Z" fill="url(#bottomFlower)"/>
            <circle cx="24" cy="24" r="3" fill="#2f1808" stroke="#fae2a8" stroke-width="1.2"/>
            <defs>
                <linearGradient id="bottomFlower" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#fae2a8"/>
                    <stop offset="55%" stop-color="#dfad61"/>
                    <stop offset="100%" stop-color="#9e6320"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    {{-- Empat Sudut Ornamen Batik Resolusi Tinggi 2x --}}
    <img src="{{ $frameTl }}" alt="" aria-hidden="true"
         class="pointer-events-none absolute left-0 top-0 z-20 hidden h-auto select-none sm:block"
         style="width: calc(var(--u) * 3.4066);">
    <img src="{{ $frameTr }}" alt="" aria-hidden="true"
         class="pointer-events-none absolute right-0 top-0 z-20 hidden h-auto select-none sm:block"
         style="width: calc(var(--u) * 3.4066);">
    <img src="{{ $frameBl }}" alt="" aria-hidden="true"
         class="pointer-events-none absolute bottom-0 left-0 z-20 hidden h-auto select-none sm:block"
         style="width: calc(var(--u) * 4.2857);">
    <img src="{{ $frameBr }}" alt="" aria-hidden="true"
         class="pointer-events-none absolute bottom-0 right-0 z-20 hidden h-auto select-none sm:block"
         style="width: calc(var(--u) * 4.2198);">

    {{-- Konten Utama Dashboard Mengisi Ruang Bingkai Secara Penuh --}}
    <main class="batik-content relative z-30 mx-auto flex w-full max-w-[1680px] flex-1 flex-col justify-between gap-3 sm:gap-4 lg:gap-4 xl:gap-5">
        <header class="flex flex-wrap items-center justify-between gap-2.5 border-b border-[#c8964e]/45 pb-2.5 sm:pb-3">
            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <img src="{{ $site->logoUrl() }}"
                     alt="Logo {{ $site->site_name }}"
                     class="h-11 w-11 shrink-0 rounded-full bg-white object-contain p-0.5 shadow-sm ring-2 ring-[#c8964e]/75 sm:h-13 sm:w-13 lg:h-14 lg:w-14">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#8c5a26] sm:text-xs">Hasil Pemilihan &middot; {{ $site->site_name }}</p>
                    <h1 class="mt-0.5 text-xl font-extrabold leading-tight tracking-tight text-[#2b1608] sm:text-2xl lg:text-3xl xl:text-[34px]">{{ $settings->election_title }}</h1>
                    <p class="mt-0.5 text-xs font-medium text-[#6e4e35] sm:text-sm">
                        {{ \App\Support\DualTime::range($settings->start_time, $settings->end_time) }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span data-state-badge class="badge bg-[#351c0a]/10 px-3 py-1 text-xs text-[#4a2810] ring-1 ring-[#8c5a26]/30 sm:text-sm">{{ $stateLabel }}</span>
                @if ($confirmed)
                    <span class="badge bg-[#fef3c7] px-3 py-1 text-xs text-[#92400e] ring-1 ring-[#d97706]/40 sm:text-sm">
                        <span class="h-2 w-2 rounded-full bg-[#b45309]"></span> Resmi Dikonfirmasi
                    </span>
                @elseif ($published)
                    <span class="badge bg-emerald-700/10 px-3 py-1 text-xs text-emerald-800 ring-1 ring-emerald-700/30 sm:text-sm">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-600"></span> Langsung
                    </span>
                @endif
                <button type="button" data-fullscreen-toggle
                        class="rounded-full border border-[#c8964e]/65 bg-[#faf1e1] px-3 py-1 text-xs font-semibold text-[#5c3614] shadow-sm transition hover:bg-[#f2e2c4] sm:text-sm">
                    Layar Penuh
                </button>
            </div>
        </header>

        @if (! $published)
            <div class="my-auto rounded-3xl border border-[#c8964e]/55 bg-[#fffdf9]/95 p-8 text-center shadow-md sm:p-12">
                <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#8c5a26] sm:text-sm">Hasil Sementara</p>
                <h2 class="mt-3 text-2xl font-bold text-[#2b1608] sm:text-3xl">Hasil pemilihan belum dipublikasikan</h2>
                <p class="mx-auto mt-2.5 max-w-xl text-sm text-[#6e4e35] sm:text-base">
                    Panitia belum mengaktifkan publikasi hasil. Halaman ini memuat ulang otomatis
                    begitu hasil dipublikasikan.
                </p>
            </div>
        @else
            <section class="grid gap-3 sm:grid-cols-3 sm:gap-4" aria-label="Ringkasan pemilihan">
                <div class="batik-kpi-card rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-3.5 shadow-[0_8px_24px_rgba(53,28,10,0.06)] sm:p-4 lg:px-5 lg:py-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">Suara Masuk</p>
                    <p data-total-votes class="batik-kpi-value mt-1 text-3xl font-extrabold tabular-nums tracking-tight text-[#2b1608] sm:text-4xl">
                        {{ number_format($summary['votes_cast'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-[#6e4e35] sm:text-sm">dari {{ number_format($summary['total_voters'], 0, ',', '.') }} pemilih</p>
                </div>

                <div class="batik-kpi-card rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-3.5 shadow-[0_8px_24px_rgba(53,28,10,0.06)] sm:p-4 lg:px-5 lg:py-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">Partisipasi</p>
                    <p data-participation class="batik-kpi-value mt-1 text-3xl font-extrabold tabular-nums tracking-tight text-[#9a5b13] sm:text-4xl">
                        {{ $summary['participation'] }}%
                    </p>
                    <div class="mt-2.5 h-2.5 w-full overflow-hidden rounded-full bg-[#eadbc3]">
                        <div data-participation-bar
                             class="h-full rounded-full bg-gradient-to-r from-[#8a5118] via-[#c78d42] to-[#e9be78] transition-[width] duration-700 ease-out"
                             style="width: {{ min(max((float) $summary['participation'], 0), 100) }}%"></div>
                    </div>
                </div>

                <div class="batik-kpi-card rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-3.5 shadow-[0_8px_24px_rgba(53,28,10,0.06)] sm:p-4 lg:px-5 lg:py-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">Total Pemilih</p>
                    <p data-total-voters class="batik-kpi-value mt-1 text-3xl font-extrabold tabular-nums tracking-tight text-[#2b1608] sm:text-4xl">
                        {{ number_format($summary['total_voters'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-[#6e4e35] sm:text-sm">terdaftar dalam daftar pemilih</p>
                </div>
            </section>

            <section class="my-auto grid items-stretch gap-3.5 {{ $candidateCount >= 2 ? 'lg:grid-cols-2' : 'mx-auto w-full max-w-3xl grid-cols-1' }} sm:gap-4 xl:gap-6" aria-label="Perolehan suara per kandidat">
                @foreach ($summary['candidates'] as $candidate)
                    <article data-candidate="{{ $candidate['id'] }}"
                             data-leading="{{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'true' : 'false' }}"
                             class="result-row">
                        <div class="flex items-center gap-4 sm:gap-5">
                            @if ($candidate['photo_url'])
                                <img src="{{ $candidate['photo_url'] }}" alt="Foto {{ $candidate['name'] }}"
                                     class="batik-candidate-photo h-20 w-16 shrink-0 rounded-2xl bg-[#f5ead8] object-cover object-[50%_20%] shadow-md ring-2 ring-[#d7a764]/65 sm:h-24 sm:w-20 lg:h-28 lg:w-24">
                            @else
                                <span class="batik-candidate-photo flex h-20 w-16 shrink-0 items-center justify-center rounded-2xl bg-[#351c0a]/10 text-2xl font-bold text-[#6e3d16] ring-1 ring-[#c8964e]/45 sm:h-24 sm:w-20 lg:h-28 lg:w-24">
                                    {{ $candidate['number'] }}
                                </span>
                            @endif

                            <div class="min-w-0 flex-1">
                                <span class="inline-flex items-center rounded-full bg-[#351c0a]/10 px-3 py-0.5 text-xs font-bold text-[#6e3d16] ring-1 ring-[#c8964e]/45 sm:text-sm">
                                    Calon No. {{ $candidate['number'] }}
                                </span>
                                <h2 class="batik-candidate-name mt-1.5 text-lg font-extrabold leading-snug text-[#2b1608] sm:text-2xl xl:text-[26px]">
                                    {{ $candidate['name'] }}
                                </h2>
                            </div>
                        </div>

                        <div class="flex items-baseline justify-between gap-3 border-t border-[#d7a764]/30 pt-3 sm:pt-4">
                            <p class="batik-vote-value text-3xl font-extrabold tabular-nums tracking-tight text-[#2b1608] sm:text-4xl">
                                <span data-votes>{{ number_format($candidate['votes'], 0, ',', '.') }}</span>
                                <span class="ml-1 text-sm font-semibold text-[#6e4e35] sm:text-base">suara</span>
                            </p>
                            <p class="batik-pct-value text-2xl font-extrabold tabular-nums text-[#9a5b13] sm:text-3xl">
                                <span data-percentage>{{ $candidate['percentage'] }}</span>%
                            </p>
                        </div>

                        <div class="result-bar">
                            <span data-bar style="width: {{ min(max((float) $candidate['percentage'], 0), 100) }}%"></span>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

        @if ($published && $confirmed && $confirmation)
            <section class="rounded-2xl border border-[#c8964e]/55 bg-[#fffdf9]/95 p-4 shadow-[0_8px_28px_rgba(53,28,10,0.08)] sm:p-6"
                     aria-label="Transparansi perhitungan persentase">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#d7a764]/40 pb-3">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-[#8c5a26]">Transparansi Perhitungan Hasil</h2>
                        <p class="mt-0.5 text-xs text-[#6e4e35] sm:text-sm">
                            Disahkan oleh <span class="font-semibold text-[#2b1608]">{{ $confirmation['confirmed_by'] }}</span>
                            pada {{ $confirmation['confirmed_at'] }}.
                        </p>
                    </div>
                    <span class="badge bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45">
                        {{ $confirmation['mode_label'] }}
                    </span>
                </div>

                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#d7a764]/30 text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-[#8c5a26]">
                                <th scope="col" class="py-2 pr-3 font-semibold">No.</th>
                                <th scope="col" class="py-2 pr-3 font-semibold">Calon Ketua</th>
                                <th scope="col" class="py-2 pr-3 text-right font-semibold">Suara</th>
                                <th scope="col" class="py-2 pr-3 font-semibold">Rincian Perhitungan</th>
                                <th scope="col" class="py-2 text-right font-semibold">Persentase Resmi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#d7a764]/25">
                            @foreach ($summary['candidates'] as $candidate)
                                <tr>
                                    <td class="py-2.5 pr-3 tabular-nums text-[#6e4e35]">{{ $candidate['number'] }}</td>
                                    <td class="py-2.5 pr-3 font-semibold text-[#2b1608]">{{ $candidate['name'] }}</td>
                                    <td class="py-2.5 pr-3 text-right tabular-nums text-[#4a2810]">
                                        {{ number_format($candidate['votes'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-2.5 pr-3 text-[#6e4e35]">
                                        @if ($confirmation['mode'] === 'manual')
                                            Input manual panitia (hitungan sistem: {{ $candidate['system_percentage'] }}% dari {{ number_format($confirmation['denominator'], 0, ',', '.') }} suara)
                                        @else
                                            {{ number_format($candidate['votes'], 0, ',', '.') }} &divide; {{ number_format($confirmation['denominator'], 0, ',', '.') }} &times; 100%
                                        @endif
                                    </td>
                                    <td class="py-2.5 text-right font-bold tabular-nums text-[#9a5b13]">
                                        {{ $candidate['percentage'] }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($confirmation['note'])
                    <p class="mt-3 rounded-xl border border-[#d7a764]/45 bg-[#faf4e8] px-3.5 py-2.5 text-xs leading-relaxed text-[#4a2810] sm:text-sm">
                        <span class="font-semibold text-[#2b1608]">Catatan Panitia:</span> {{ $confirmation['note'] }}
                    </p>
                @endif
            </section>
        @endif

        <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-[#c8964e]/40 pt-2.5 text-xs text-[#6e4e35] sm:mx-[calc(var(--u)*1.8)] sm:text-sm lg:mx-[calc(var(--u)*1.4)]">
            <p>
                @if ($confirmed)
                    Hasil resmi dikonfirmasi panitia &middot; diperbarui otomatis setiap 10 detik.
                @else
                    Hasil &amp; persentase real-time &middot; diperbarui otomatis setiap 10 detik.
                @endif
            </p>
            <div class="flex flex-wrap items-center gap-4">
                <span>Diperbarui: <span data-updated class="font-semibold tabular-nums text-[#4a2810]">{{ \App\Support\DualTime::clock(now()) }}</span></span>
                <a href="{{ route('home') }}" class="font-semibold text-[#8c5a26] underline decoration-[#c8964e]/75 underline-offset-4 transition hover:text-[#2b1608]">
                    Halaman pemilih &rarr;
                </a>
            </div>
        </footer>
    </main>
</div>

<p data-live-status class="sr-only" role="status" aria-live="polite"></p>

<script>
    const statsUrl = @json(route('public.dashboard.stats'));
    const fsBtn = document.querySelector('[data-fullscreen-toggle]');
    if (fsBtn) {
        const syncFsLabel = () => {
            fsBtn.textContent = document.fullscreenElement ? 'Keluar Layar Penuh' : 'Layar Penuh';
        };
        fsBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.().catch(() => {});
            }
        });
        document.addEventListener('fullscreenchange', syncFsLabel);
    }
    const initiallyPublished = @json($published);
    const initiallyConfirmed = @json($confirmed);
    const numberFormat = new Intl.NumberFormat('id-ID');
    const stateLabels = @json($stateLabels);
    const liveStatus = document.querySelector('[data-live-status]');

    function applyResults(summary) {
        const totalVotesEl = document.querySelector('[data-total-votes]');
        if (totalVotesEl) totalVotesEl.textContent = numberFormat.format(summary.votes_cast);

        const totalVotersEl = document.querySelector('[data-total-voters]');
        if (totalVotersEl) totalVotersEl.textContent = numberFormat.format(summary.total_voters);

        const partEl = document.querySelector('[data-participation]');
        if (partEl) partEl.textContent = `${summary.participation}%`;

        const partBar = document.querySelector('[data-participation-bar]');
        if (partBar) partBar.style.width = `${Math.min(Math.max(summary.participation, 0), 100)}%`;

        const topVotes = Math.max(0, ...summary.candidates.map((candidate) => candidate.votes));

        summary.candidates.forEach((candidate) => {
            const row = document.querySelector(`[data-candidate="${candidate.id}"]`);
            if (!row) return;

            const votesEl = row.querySelector('[data-votes]');
            if (votesEl) votesEl.textContent = numberFormat.format(candidate.votes);

            const pctEl = row.querySelector('[data-percentage]');
            if (pctEl) pctEl.textContent = candidate.percentage;

            const barEl = row.querySelector('[data-bar]');
            if (barEl) barEl.style.width = `${Math.min(Math.max(candidate.percentage, 0), 100)}%`;

            row.dataset.leading = String(topVotes > 0 && candidate.votes === topVotes);
        });
    }

    async function refreshResults() {
        if (document.hidden) return;

        try {
            const response = await fetch(statsUrl, {
                headers: { Accept: 'application/json' },
                cache: 'no-store',
            });

            if (!response.ok) return;

            const data = await response.json();

            if (Boolean(data.published) !== initiallyPublished || Boolean(data.confirmed) !== initiallyConfirmed) {
                window.location.reload();
                return;
            }

            if (!data.published || !data.summary) return;

            applyResults(data.summary);
            document.querySelector('[data-updated]').textContent = data.updated_at;
            liveStatus.textContent = `Hasil diperbarui ${data.updated_at}`;

            const badge = document.querySelector('[data-state-badge]');
            if (badge && stateLabels[data.state]) badge.textContent = stateLabels[data.state];
        } catch (error) {
            // Abaikan kegagalan sementara; percobaan berikutnya otomatis.
        }
    }

    window.setInterval(refreshResults, 10000);
</script>
</body>
</html>
