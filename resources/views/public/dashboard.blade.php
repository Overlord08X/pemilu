<!DOCTYPE html>
<html lang="id" class="h-full">
@php
    $site ??= \App\Models\SiteSetting::current();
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
    $candidateCount = $published ? $summary['candidates']->count() : 0;

    $formatCountdown = static function (int $seconds): string {
        $seconds = max(0, $seconds);
        $days = intdiv($seconds, 86400);
        $hms = sprintf('%02d:%02d:%02d', intdiv($seconds % 86400, 3600), intdiv($seconds % 3600, 60), $seconds % 60);

        return $days > 0 ? "{$days} hr {$hms}" : $hms;
    };

    $initialUrgent = false;
    if ($state === 'open') {
        $remainingSeconds = max(0, (int) floor(($timing['end_at_ms'] - $timing['server_now_ms']) / 1000));
        $initialCountdownLabel = 'Sisa Waktu Vote';
        $initialCountdownValue = $formatCountdown($remainingSeconds);
        $initialCountdownNote = 'Ditutup ' . $timing['end_label'];
        $initialUrgent = $remainingSeconds <= 300;
    } elseif ($state === 'not_started') {
        $remainingSeconds = max(0, (int) floor(($timing['start_at_ms'] - $timing['server_now_ms']) / 1000));
        $initialCountdownLabel = 'Mulai Vote Dalam';
        $initialCountdownValue = $formatCountdown($remainingSeconds);
        $initialCountdownNote = 'Dibuka ' . $timing['start_label'];
    } elseif ($state === 'ended') {
        $initialCountdownLabel = 'Waktu Vote';
        $initialCountdownValue = '00:00:00';
        $initialCountdownNote = match ($timing['end_reason'] ?? 'expired') {
            'early' => 'Dihentikan oleh panitia',
            'all_voted' => 'Seluruh pemilih telah memilih',
            default => 'Ditutup ' . $timing['end_label'],
        };
    } else {
        $initialCountdownLabel = 'Status Voting';
        $initialCountdownValue = 'Ditutup';
        $initialCountdownNote = 'Pemilihan tidak aktif';
    }
@endphp

<div class="batik-shell relative flex min-h-dvh w-full flex-col justify-between overflow-x-clip">
    @include('partials.batik-frame', ['uid' => 'pub'])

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
                <div class="mx-auto mt-6 inline-block rounded-2xl border border-[#c8964e]/50 bg-[#faf1e1] px-6 py-4 shadow-sm">
                    <p data-countdown-label class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">{{ $initialCountdownLabel }}</p>
                    <p data-countdown-value
                       class="mt-1 text-3xl font-extrabold tabular-nums tracking-tight sm:text-4xl {{ $initialUrgent ? 'text-[#991b1b]' : 'text-[#2b1608]' }}">
                        {{ $initialCountdownValue }}
                    </p>
                    <p data-countdown-note class="mt-1 text-xs font-medium text-[#6e4e35] sm:text-sm">{{ $initialCountdownNote }}</p>
                </div>
            </div>
        @else
            <section class="grid grid-cols-2 gap-3 {{ $confirmed ? 'lg:grid-cols-4' : 'sm:grid-cols-3' }} sm:gap-4" aria-label="Ringkasan pemilihan">
                <div class="batik-kpi-card rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-3.5 shadow-[0_8px_24px_rgba(53,28,10,0.06)] sm:p-4 lg:px-5 lg:py-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">Suara Masuk</p>
                    <p data-total-votes class="batik-kpi-value mt-1 text-3xl font-extrabold tabular-nums tracking-tight text-[#2b1608] sm:text-4xl">
                        {{ number_format($summary['votes_cast'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-[#6e4e35] sm:text-sm">dari {{ number_format($summary['total_voters'], 0, ',', '.') }} pemilih</p>
                </div>

                @if ($confirmed)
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
                @endif

                <div class="batik-kpi-card rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-3.5 shadow-[0_8px_24px_rgba(53,28,10,0.06)] sm:p-4 lg:px-5 lg:py-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">Total Pemilih</p>
                    <p data-total-voters class="batik-kpi-value mt-1 text-3xl font-extrabold tabular-nums tracking-tight text-[#2b1608] sm:text-4xl">
                        {{ number_format($summary['total_voters'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs font-medium text-[#6e4e35] sm:text-sm">terdaftar dalam daftar pemilih</p>
                </div>

                <div class="batik-kpi-card {{ $confirmed ? '' : 'col-span-2 sm:col-span-1' }} rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-3.5 shadow-[0_8px_24px_rgba(53,28,10,0.06)] sm:p-4 lg:px-5 lg:py-4">
                    <p data-countdown-label class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26] sm:text-xs">{{ $initialCountdownLabel }}</p>
                    <p data-countdown-value
                       class="batik-kpi-value mt-1 text-3xl font-extrabold tabular-nums tracking-tight sm:text-4xl {{ $initialUrgent ? 'text-[#991b1b]' : 'text-[#2b1608]' }}">
                        {{ $initialCountdownValue }}
                    </p>
                    <p data-countdown-note class="mt-1 text-xs font-medium text-[#6e4e35] sm:text-sm">{{ $initialCountdownNote }}</p>
                </div>
            </section>

            <section class="my-auto grid items-stretch gap-3.5 {{ $candidateCount >= 2 ? 'lg:grid-cols-2' : 'mx-auto w-full max-w-3xl grid-cols-1' }} sm:gap-4 xl:gap-6" aria-label="Perolehan suara per kandidat">
                @foreach ($summary['candidates'] as $candidate)
                    <article data-candidate="{{ $candidate['id'] }}"
                             data-leading="{{ $confirmed && $topVotes > 0 && $candidate['votes'] === $topVotes ? 'true' : 'false' }}"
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
                            @if ($confirmed)
                                <p class="batik-pct-value text-2xl font-extrabold tabular-nums text-[#9a5b13] sm:text-3xl">
                                    <span data-percentage>{{ $candidate['percentage'] }}</span>%
                                </p>
                            @else
                                <span class="rounded-full bg-[#faf1e1] px-3 py-1 text-xs font-semibold text-[#8c5a26] ring-1 ring-[#c8964e]/40">
                                    Persentase usai konfirmasi
                                </span>
                            @endif
                        </div>

                        @if ($confirmed)
                            <div class="result-bar">
                                <span data-bar style="width: {{ min(max((float) $candidate['percentage'], 0), 100) }}%"></span>
                            </div>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif

        <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-[#c8964e]/40 pt-2.5 text-xs text-[#6e4e35] sm:mx-[calc(var(--u)*1.8)] sm:text-sm lg:mx-[calc(var(--u)*1.4)]">
            <p>
                @if ($confirmed)
                    Hasil resmi dikonfirmasi panitia &middot; diperbarui otomatis setiap 10 detik.
                @else
                    Suara masuk real-time setiap 10 detik &middot; persentase tampil setelah dikonfirmasi panitia.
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
    let timing = @json($timing);
    let clockOffsetMs = timing.server_now_ms - Date.now();
    let lastBoundarySyncedState = null;

    const numberFormat = new Intl.NumberFormat('id-ID');
    const stateLabels = @json($stateLabels);
    const liveStatus = document.querySelector('[data-live-status]');
    const countdownLabelEl = document.querySelector('[data-countdown-label]');
    const countdownValueEl = document.querySelector('[data-countdown-value]');
    const countdownNoteEl = document.querySelector('[data-countdown-note]');

    function formatRemaining(seconds) {
        const safe = Math.max(0, Math.floor(seconds));
        const days = Math.floor(safe / 86400);
        const hours = String(Math.floor((safe % 86400) / 3600)).padStart(2, '0');
        const mins = String(Math.floor((safe % 3600) / 60)).padStart(2, '0');
        const secs = String(safe % 60).padStart(2, '0');
        const hms = `${hours}:${mins}:${secs}`;

        return days > 0 ? `${days} hr ${hms}` : hms;
    }

    function setCountdownUrgent(isUrgent) {
        if (!countdownValueEl) return;
        countdownValueEl.classList.toggle('text-[#991b1b]', isUrgent);
        countdownValueEl.classList.toggle('text-[#2b1608]', !isUrgent);
    }

    function renderCountdown() {
        if (!countdownLabelEl || !countdownValueEl || !countdownNoteEl || !timing) return;

        const nowMs = Date.now() + clockOffsetMs;

        if (timing.state === 'open') {
            const remainingSec = Math.max(0, Math.floor((timing.end_at_ms - nowMs) / 1000));
            countdownLabelEl.textContent = 'Sisa Waktu Vote';
            countdownValueEl.textContent = formatRemaining(remainingSec);
            countdownNoteEl.textContent = `Ditutup ${timing.end_label}`;
            setCountdownUrgent(remainingSec <= 300);

            if (remainingSec === 0 && lastBoundarySyncedState !== 'open') {
                lastBoundarySyncedState = 'open';
                window.setTimeout(refreshResults, 1200);
            }
            return;
        }

        if (timing.state === 'not_started') {
            const remainingSec = Math.max(0, Math.floor((timing.start_at_ms - nowMs) / 1000));
            countdownLabelEl.textContent = 'Mulai Vote Dalam';
            countdownValueEl.textContent = formatRemaining(remainingSec);
            countdownNoteEl.textContent = `Dibuka ${timing.start_label}`;
            setCountdownUrgent(false);

            if (remainingSec === 0 && lastBoundarySyncedState !== 'not_started') {
                lastBoundarySyncedState = 'not_started';
                window.setTimeout(refreshResults, 1200);
            }
            return;
        }

        setCountdownUrgent(false);

        if (timing.state === 'ended') {
            countdownLabelEl.textContent = 'Waktu Vote';
            countdownValueEl.textContent = '00:00:00';
            if (timing.end_reason === 'early') {
                countdownNoteEl.textContent = 'Dihentikan oleh panitia';
            } else if (timing.end_reason === 'all_voted') {
                countdownNoteEl.textContent = 'Seluruh pemilih telah memilih';
            } else {
                countdownNoteEl.textContent = `Ditutup ${timing.end_label}`;
            }
            return;
        }

        countdownLabelEl.textContent = 'Status Voting';
        countdownValueEl.textContent = 'Ditutup';
        countdownNoteEl.textContent = 'Pemilihan tidak aktif';
    }

    function applyResults(summary) {
        const totalVotesEl = document.querySelector('[data-total-votes]');
        if (totalVotesEl) totalVotesEl.textContent = numberFormat.format(summary.votes_cast);

        const totalVotersEl = document.querySelector('[data-total-voters]');
        if (totalVotersEl) totalVotersEl.textContent = numberFormat.format(summary.total_voters);

        if (summary.confirmed) {
            const partEl = document.querySelector('[data-participation]');
            if (partEl) partEl.textContent = `${summary.participation}%`;

            const partBar = document.querySelector('[data-participation-bar]');
            if (partBar) partBar.style.width = `${Math.min(Math.max(summary.participation, 0), 100)}%`;
        }

        const topVotes = Math.max(0, ...summary.candidates.map((candidate) => candidate.votes));

        summary.candidates.forEach((candidate) => {
            const row = document.querySelector(`[data-candidate="${candidate.id}"]`);
            if (!row) return;

            const votesEl = row.querySelector('[data-votes]');
            if (votesEl) votesEl.textContent = numberFormat.format(candidate.votes);

            if (summary.confirmed && candidate.percentage !== null) {
                const pctEl = row.querySelector('[data-percentage]');
                if (pctEl) pctEl.textContent = candidate.percentage;

                const barEl = row.querySelector('[data-bar]');
                if (barEl) barEl.style.width = `${Math.min(Math.max(candidate.percentage, 0), 100)}%`;
            }

            row.dataset.leading = String(Boolean(summary.confirmed) && topVotes > 0 && candidate.votes === topVotes);
        });
    }

    async function refreshResults() {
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

            if (data.timing) {
                if (data.timing.state !== timing?.state) {
                    lastBoundarySyncedState = null;
                }
                timing = data.timing;
                clockOffsetMs = timing.server_now_ms - Date.now();
                renderCountdown();
            }

            const badge = document.querySelector('[data-state-badge]');
            if (badge && stateLabels[data.state]) badge.textContent = stateLabels[data.state];

            if (!data.published || !data.summary) return;

            applyResults(data.summary);
            const updatedEl = document.querySelector('[data-updated]');
            if (updatedEl) updatedEl.textContent = data.updated_at;
            if (liveStatus) liveStatus.textContent = `Hasil diperbarui ${data.updated_at}`;
        } catch (error) {
            // Abaikan kegagalan sementara; percobaan berikutnya otomatis.
        }
    }

    renderCountdown();
    window.setInterval(renderCountdown, 1000);
    window.setInterval(() => {
        if (!document.hidden) refreshResults();
    }, 10000);
</script>
</body>
</html>
