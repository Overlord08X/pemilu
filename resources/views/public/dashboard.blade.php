<!DOCTYPE html>
<html lang="id" class="h-full">
@php
    $site ??= \App\Models\SiteSetting::current();
    $frameUrl = \Illuminate\Support\Facades\Vite::asset('resources/assets/dashboard-frame.png');
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#351c0a">
    <link rel="icon" type="image/png" href="{{ $site->faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>Hasil Pemilihan &middot; {{ $settings->election_title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#180c05] bg-[radial-gradient(ellipse_at_top,rgba(215,167,100,0.16),transparent_65%),linear-gradient(180deg,#1a0d05_0%,#241207_55%,#140903_100%)] text-[#2b1608] antialiased">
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

<div class="flex min-h-dvh w-full flex-col items-center justify-center px-3 py-4 sm:px-5 sm:py-5">
    <div class="batik-stage batik-canvas relative w-full max-w-[1260px] overflow-hidden rounded-2xl border-[3px] border-[#351c0a] shadow-[0_24px_70px_rgba(0,0,0,0.68)] ring-1 ring-[#d7a764]/45 lg:border-0">
        {{-- Banner atas bingkai untuk layar kecil atau jendela pendek --}}
        <div class="batik-mobile-banner aspect-[1050/64] w-full overflow-hidden border-b-2 border-[#c8964e] bg-[#351c0a]">
            <img src="{{ $frameUrl }}" alt="Bingkai {{ $site->site_name }}" class="h-auto w-full select-none">
        </div>

        <div class="batik-stage-inner relative z-10">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-[#d7a764]/40 pb-2.5">
                <div class="flex min-w-0 items-center gap-3">
                    <img src="{{ $site->logoUrl() }}"
                         alt="Logo {{ $site->site_name }}"
                         class="h-10 w-10 shrink-0 rounded-full bg-white object-contain shadow-sm ring-2 ring-[#d7a764]/60 sm:h-11 sm:w-11">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#8c5a26]">Hasil Pemilihan &middot; {{ $site->site_name }}</p>
                        <h1 class="text-lg font-bold leading-tight tracking-tight text-[#2b1608] sm:text-2xl lg:text-[25px]">{{ $settings->election_title }}</h1>
                        <p class="mt-0.5 text-xs text-[#6e4e35] sm:text-sm">
                            {{ \App\Support\DualTime::range($settings->start_time, $settings->end_time) }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span data-state-badge class="badge bg-[#351c0a]/10 text-[#4a2810] ring-1 ring-[#8c5a26]/25">{{ $stateLabel }}</span>
                    @if ($confirmed)
                        <span class="badge bg-[#fef3c7] text-[#92400e] ring-1 ring-[#d97706]/35">
                            <span class="h-2 w-2 rounded-full bg-[#b45309]"></span> Resmi Dikonfirmasi
                        </span>
                    @elseif ($published)
                        <span class="badge bg-emerald-700/10 text-emerald-800 ring-1 ring-emerald-700/25">
                            <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-600"></span> Langsung
                        </span>
                    @endif
                    <button type="button" data-fullscreen-toggle
                            class="rounded-full border border-[#c8964e]/55 bg-[#faf1e1] px-3 py-1 text-xs font-semibold text-[#5c3614] transition hover:bg-[#f2e2c4]">
                        Layar Penuh
                    </button>
                </div>
            </header>

            @if (! $published)
                <div class="my-auto rounded-2xl border border-[#d7a764]/45 bg-[#fffdf8]/90 p-8 text-center shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#8c5a26]">Hasil Sementara</p>
                    <h2 class="mt-2.5 text-xl font-bold text-[#2b1608] sm:text-2xl">Hasil pemilihan belum dipublikasikan</h2>
                    <p class="mx-auto mt-2 max-w-xl text-sm text-[#6e4e35]">
                        Panitia belum mengaktifkan publikasi hasil. Halaman ini memuat ulang otomatis
                        begitu hasil dipublikasikan.
                    </p>
                </div>
            @else
                <section class="grid gap-2.5 sm:grid-cols-3 lg:gap-3" aria-label="Ringkasan pemilihan">
                    <div class="rounded-2xl border border-[#d7a764]/45 bg-[#fffdf8]/95 p-3.5 shadow-[0_6px_22px_rgba(53,28,10,0.06)] lg:px-4 lg:py-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26]">Suara Masuk</p>
                        <p data-total-votes class="mt-0.5 text-2xl font-bold tabular-nums tracking-tight text-[#2b1608] sm:text-3xl lg:text-[34px]">
                            {{ number_format($summary['votes_cast'], 0, ',', '.') }}
                        </p>
                        <p class="mt-0.5 text-xs text-[#6e4e35]">dari {{ number_format($summary['total_voters'], 0, ',', '.') }} pemilih</p>
                    </div>

                    <div class="rounded-2xl border border-[#d7a764]/45 bg-[#fffdf8]/95 p-3.5 shadow-[0_6px_22px_rgba(53,28,10,0.06)] lg:px-4 lg:py-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26]">Partisipasi</p>
                        <p data-participation class="mt-0.5 text-2xl font-bold tabular-nums tracking-tight text-[#9a5b13] sm:text-3xl lg:text-[34px]">
                            {{ $summary['participation'] }}%
                        </p>
                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#eadbc3]">
                            <div data-participation-bar
                                 class="h-full rounded-full bg-gradient-to-r from-[#8a5118] via-[#c78d42] to-[#e9be78] transition-[width] duration-700 ease-out"
                                 style="width: {{ min(max((float) $summary['participation'], 0), 100) }}%"></div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#d7a764]/45 bg-[#fffdf8]/95 p-3.5 shadow-[0_6px_22px_rgba(53,28,10,0.06)] lg:px-4 lg:py-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c5a26]">Total Pemilih</p>
                        <p data-total-voters class="mt-0.5 text-2xl font-bold tabular-nums tracking-tight text-[#2b1608] sm:text-3xl lg:text-[34px]">
                            {{ number_format($summary['total_voters'], 0, ',', '.') }}
                        </p>
                        <p class="mt-0.5 text-xs text-[#6e4e35]">terdaftar dalam daftar pemilih</p>
                    </div>
                </section>

                <section class="grid gap-2.5 {{ $candidateCount > 2 ? 'lg:grid-cols-2' : 'grid-cols-1' }} lg:gap-3" aria-label="Perolehan suara per kandidat">
                    @foreach ($summary['candidates'] as $candidate)
                        <article data-candidate="{{ $candidate['id'] }}"
                                 data-leading="{{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'true' : 'false' }}"
                                 class="result-row">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3.5">
                                    @if ($candidate['photo_url'])
                                        <img src="{{ $candidate['photo_url'] }}" alt="Foto {{ $candidate['name'] }}"
                                             class="h-14 w-14 shrink-0 rounded-xl bg-[#f5ead8] object-cover object-[50%_25%] shadow-sm ring-2 ring-[#d7a764]/50 sm:h-16 sm:w-16">
                                    @else
                                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#351c0a]/10 text-lg font-bold text-[#6e3d16] ring-1 ring-[#c8964e]/40 sm:h-16 sm:w-16">
                                            {{ $candidate['number'] }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <span class="inline-flex items-center rounded-full bg-[#351c0a]/10 px-2.5 py-0.5 text-xs font-bold text-[#6e3d16] ring-1 ring-[#c8964e]/40">
                                            Calon No. {{ $candidate['number'] }}
                                        </span>
                                        <p class="mt-1 text-base font-bold leading-snug text-[#2b1608] sm:text-lg lg:text-xl">{{ $candidate['name'] }}</p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="text-xl font-bold tabular-nums tracking-tight text-[#2b1608] sm:text-2xl lg:text-[28px]">
                                        <span data-votes>{{ number_format($candidate['votes'], 0, ',', '.') }}</span>
                                        <span class="text-xs font-medium text-[#6e4e35] sm:text-sm">suara</span>
                                    </p>
                                    <p class="text-sm font-bold tabular-nums text-[#9a5b13]">
                                        <span data-percentage>{{ $candidate['percentage'] }}</span>%
                                    </p>
                                </div>
                            </div>

                            <div class="result-bar mt-2.5">
                                <span data-bar style="width: {{ min(max((float) $candidate['percentage'], 0), 100) }}%"></span>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif

            <footer class="flex flex-wrap items-center justify-between gap-2 border-t border-[#d7a764]/40 px-1 pt-2 text-[11px] text-[#6e4e35] sm:px-4 sm:text-xs lg:mx-[5%]">
                <p>
                    @if ($confirmed)
                        Hasil resmi dikonfirmasi panitia &middot; diperbarui otomatis setiap 10 detik.
                    @else
                        Hasil &amp; persentase real-time &middot; diperbarui otomatis setiap 10 detik.
                    @endif
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <span>Diperbarui: <span data-updated class="font-semibold tabular-nums text-[#4a2810]">{{ \App\Support\DualTime::clock(now()) }}</span></span>
                    <a href="{{ route('home') }}" class="font-semibold text-[#8c5a26] underline decoration-[#c8964e]/70 underline-offset-4 transition hover:text-[#2b1608]">
                        Halaman pemilih &rarr;
                    </a>
                </div>
            </footer>
        </div>

        {{-- Bingkai batik transparan menutupi tepi kanvas pada layar desktop & proyektor --}}
        <img src="{{ $frameUrl }}" alt="" aria-hidden="true"
             class="batik-frame-overlay pointer-events-none absolute inset-0 z-20 h-full w-full select-none object-fill">
    </div>

    @if ($published && $confirmed && $confirmation)
        <section class="batik-canvas mt-5 w-full max-w-[1260px] rounded-2xl border-2 border-[#c8964e]/60 p-5 shadow-[0_18px_50px_rgba(0,0,0,0.45)]"
                 aria-label="Transparansi perhitungan persentase">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#d7a764]/40 pb-3">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#8c5a26]">Transparansi Perhitungan Hasil</h2>
                    <p class="mt-0.5 text-xs text-[#6e4e35]">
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
                <p class="mt-3 rounded-xl border border-[#d7a764]/45 bg-[#fffdf8]/85 px-3.5 py-2.5 text-xs leading-relaxed text-[#4a2810]">
                    <span class="font-semibold text-[#2b1608]">Catatan Panitia:</span> {{ $confirmation['note'] }}
                </p>
            @endif
        </section>
    @endif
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
