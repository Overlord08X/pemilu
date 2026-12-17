<!DOCTYPE html>
<html lang="id" class="h-full">
@php
    $site ??= \App\Models\SiteSetting::current();
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#020617">
    <link rel="icon" type="image/png" href="{{ $site->faviconUrl() }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>Layar Proyektor &middot; {{ $settings->election_title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme-script')
</head>
<body class="min-h-full bg-slate-950 text-slate-100">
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
@endphp

<div class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 lg:py-10">
    <header class="flex flex-wrap items-start justify-between gap-4 border-b border-white/10 pb-5">
        <div class="flex min-w-0 items-center gap-4">
            <img src="{{ $site->logoUrl() }}"
                 alt="Logo {{ $site->site_name }}"
                 class="h-14 w-14 shrink-0 rounded-full bg-white object-contain shadow-lg ring-2 ring-white/15 sm:h-16 sm:w-16">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-indigo-400">Layar Proyektor &middot; {{ $site->site_name }}</p>
                <h1 class="mt-1 text-2xl font-bold leading-tight tracking-tight sm:text-3xl lg:text-4xl">{{ $settings->election_title }}</h1>
                <p class="mt-2 text-sm text-slate-400">
                    {{ \App\Support\DualTime::range($settings->start_time, $settings->end_time) }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span data-state-badge class="badge bg-white/10 text-slate-200 ring-1 ring-white/10">{{ $stateLabel }}</span>
            @if ($confirmed)
                <span class="badge bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-400/30">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Resmi Dikonfirmasi
                </span>
            @elseif ($published)
                <span class="badge bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-400/30">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span> Langsung
                </span>
            @endif
            <button type="button" data-fullscreen-toggle
                    class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-200 transition hover:bg-white/15">
                Layar Penuh
            </button>
        </div>
    </header>

    @if (! $published)
        <div class="mt-10 rounded-3xl border border-white/10 bg-white/[0.04] p-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-indigo-400">Hasil Sementara</p>
            <h2 class="mt-3 text-xl font-bold sm:text-2xl">Hasil pemilihan belum dipublikasikan</h2>
            <p class="mx-auto mt-2 max-w-xl text-sm text-slate-400">
                Panitia belum mengaktifkan publikasi hasil. Halaman ini memuat ulang otomatis
                begitu hasil dipublikasikan.
            </p>
        </div>
    @else
        <section class="mt-6 grid gap-3 {{ $confirmed ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }}" aria-label="Ringkasan pemilihan">
            <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Suara Masuk</p>
                <p data-total-votes class="mt-2 text-4xl font-bold tabular-nums tracking-tight text-white">
                    {{ number_format($summary['votes_cast'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">dari {{ number_format($summary['total_voters'], 0, ',', '.') }} pemilih</p>
            </div>

            @if ($confirmed)
                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Partisipasi</p>
                    <p data-participation class="mt-2 text-4xl font-bold tabular-nums tracking-tight text-emerald-400">
                        {{ $summary['participation'] }}%
                    </p>
                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                        <div data-participation-bar class="h-full rounded-full bg-emerald-400 transition-[width] duration-700 ease-out"
                             style="width: {{ min(max((float) $summary['participation'], 0), 100) }}%"></div>
                    </div>
                </div>
            @endif

            <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total Pemilih</p>
                <p data-total-voters class="mt-2 text-4xl font-bold tabular-nums tracking-tight text-white">
                    {{ number_format($summary['total_voters'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-500">terdaftar dalam daftar pemilih</p>
            </div>
        </section>

        <section class="mt-6 space-y-3" aria-label="Perolehan suara per kandidat">
            @foreach ($summary['candidates'] as $candidate)
                <article data-candidate="{{ $candidate['id'] }}"
                         data-leading="{{ $confirmed && $topVotes > 0 && $candidate['votes'] === $topVotes ? 'true' : 'false' }}"
                         class="result-row">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-4">
                            @if ($candidate['photo_url'])
                                <img src="{{ $candidate['photo_url'] }}" alt="Foto {{ $candidate['name'] }}"
                                     class="h-16 w-16 shrink-0 rounded-2xl bg-slate-900 object-cover object-[50%_25%] shadow ring-1 ring-white/15 sm:h-20 sm:w-20">
                            @else
                                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-xl font-bold text-white ring-1 ring-white/15 sm:h-20 sm:w-20">
                                    {{ $candidate['number'] }}
                                </span>
                            @endif
                            <div class="min-w-0">
                                <span class="inline-flex items-center rounded-full bg-indigo-500/20 px-2.5 py-0.5 text-xs font-semibold text-indigo-300 ring-1 ring-indigo-400/30">
                                    Calon No. {{ $candidate['number'] }}
                                </span>
                                <p class="mt-1.5 truncate text-base font-bold text-white sm:text-xl">{{ $candidate['name'] }}</p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-2xl font-bold tabular-nums tracking-tight text-white sm:text-3xl">
                                <span data-votes>{{ number_format($candidate['votes'], 0, ',', '.') }}</span>
                                <span class="text-sm font-normal text-slate-400">suara</span>
                            </p>
                            @if ($confirmed)
                                <p class="text-sm font-semibold tabular-nums text-indigo-300">
                                    <span data-percentage>{{ $candidate['percentage'] }}</span>%
                                </p>
                            @endif
                        </div>
                    </div>

                    @if ($confirmed)
                        <div class="result-bar mt-3">
                            <span data-bar style="width: {{ min(max((float) $candidate['percentage'], 0), 100) }}%"></span>
                        </div>
                    @endif
                </article>
            @endforeach
        </section>

        @if ($confirmed && $confirmation)
            <section class="mt-6 rounded-2xl border border-white/10 bg-white/[0.04] p-5" aria-label="Transparansi perhitungan persentase">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-3">
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-300">Transparansi Perhitungan Hasil</h2>
                        <p class="mt-0.5 text-xs text-slate-400">
                            Disahkan oleh <span class="font-semibold text-slate-200">{{ $confirmation['confirmed_by'] }}</span>
                            pada {{ $confirmation['confirmed_at'] }}.
                        </p>
                    </div>
                    <span class="badge bg-indigo-500/20 text-indigo-200 ring-1 ring-indigo-400/30">
                        {{ $confirmation['mode_label'] }}
                    </span>
                </div>

                <div class="mt-3 overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10 text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-slate-400">
                                <th scope="col" class="py-2 pr-3 font-semibold">No.</th>
                                <th scope="col" class="py-2 pr-3 font-semibold">Calon Ketua</th>
                                <th scope="col" class="py-2 pr-3 text-right font-semibold">Suara</th>
                                <th scope="col" class="py-2 pr-3 font-semibold">Rincian Perhitungan</th>
                                <th scope="col" class="py-2 text-right font-semibold">Persentase Resmi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @foreach ($summary['candidates'] as $candidate)
                                <tr>
                                    <td class="py-2.5 pr-3 tabular-nums text-slate-300">{{ $candidate['number'] }}</td>
                                    <td class="py-2.5 pr-3 font-semibold text-white">{{ $candidate['name'] }}</td>
                                    <td class="py-2.5 pr-3 text-right tabular-nums text-slate-200">
                                        {{ number_format($candidate['votes'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-2.5 pr-3 text-slate-400">
                                        @if ($confirmation['mode'] === 'manual')
                                            Input manual panitia (hitungan sistem: {{ $candidate['system_percentage'] }}% dari {{ number_format($confirmation['denominator'], 0, ',', '.') }} suara)
                                        @else
                                            {{ number_format($candidate['votes'], 0, ',', '.') }} &divide; {{ number_format($confirmation['denominator'], 0, ',', '.') }} &times; 100%
                                        @endif
                                    </td>
                                    <td class="py-2.5 text-right font-bold tabular-nums text-emerald-300">
                                        {{ $candidate['percentage'] }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($confirmation['note'])
                    <p class="mt-3 rounded-xl border border-white/10 bg-white/[0.03] px-3.5 py-2.5 text-xs leading-relaxed text-slate-300">
                        <span class="font-semibold text-slate-200">Catatan Panitia:</span> {{ $confirmation['note'] }}
                    </p>
                @endif
            </section>
        @endif

        <footer class="mt-8 flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-4 text-xs text-slate-500">
            <p>
                @if ($confirmed)
                    Hasil resmi dikonfirmasi panitia &middot; diperbarui otomatis setiap 10 detik.
                @else
                    Menampilkan jumlah suara masuk &amp; foto kandidat &middot; persentase resmi ditampilkan di layar proyektor setelah pemilihan berakhir &amp; dikonfirmasi panitia.
                @endif
            </p>
            <p>Terakhir diperbarui: <span data-updated class="tabular-nums text-slate-400">{{ \App\Support\DualTime::clock(now()) }}</span></p>
        </footer>
    @endif

    <p class="mt-8 text-center text-xs text-slate-600">
        <a href="{{ route('admin.dashboard') }}" class="rounded transition hover:text-slate-400">Kembali ke Dasbor Admin</a>
    </p>
</div>

<p data-live-status class="sr-only" role="status" aria-live="polite"></p>

<script>
    const statsUrl = @json(route('projector.dashboard.stats'));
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

            if (summary.confirmed) {
                const pctEl = row.querySelector('[data-percentage]');
                if (pctEl) pctEl.textContent = candidate.percentage;

                const barEl = row.querySelector('[data-bar]');
                if (barEl) barEl.style.width = `${Math.min(Math.max(candidate.percentage, 0), 100)}%`;
            }

            row.dataset.leading = String(summary.confirmed && topVotes > 0 && candidate.votes === topVotes);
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

            if (!data.published || !initiallyPublished || Boolean(data.confirmed) !== initiallyConfirmed) {
                window.location.reload();
                return;
            }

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
