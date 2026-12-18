@extends('layouts.app')

@section('title', 'Dasbor Pemantauan')

@section('content')
    @php
        $topVotes = (int) $summary['candidates']->max('votes');
        $selectedMode = old('mode', $election->results_calculation_mode ?: 'system');
        $defaultDenominator = (int) old('denominator', $election->results_denominator ?: $summary['votes_cast']);
    @endphp

    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8] sm:text-2xl">Dasbor Pemantauan</h1>
            <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
                {{ $election->election_title }} &middot; diperbarui otomatis setiap 10 detik.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('public.dashboard') }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                Lihat Layar Publik &#8599;
            </a>
            <span id="election-state-badge" class="badge {{ $state === 'open' ? 'bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45 dark:bg-[#d7a764]/20 dark:text-[#fae2a8]' : ($state === 'ended' ? 'bg-emerald-100 text-emerald-700' : 'bg-[#faf1e1] text-[#6e4e35] ring-1 ring-[#c8964e]/35 dark:bg-[#2a1508] dark:text-[#d9bd93]') }}">
                {{ $election->stateLabel() }}
            </span>
            <span class="badge bg-emerald-100 text-emerald-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span> Live
            </span>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="stat-card">
            <p class="stat-label">Total Pemilih</p>
            <p id="stat-voters" class="stat-value">{{ number_format($summary['total_voters'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Suara Masuk</p>
            <p id="stat-votes" class="stat-value text-[#9a5b13] dark:text-[#f4c586]">{{ number_format($summary['votes_cast'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Partisipasi</p>
            <p id="stat-participation" class="stat-value text-emerald-700 dark:text-emerald-400">{{ $summary['participation'] }}%</p>
            <div class="bar mt-3">
                <div id="stat-participation-bar" class="bar-fill"
                     style="width: {{ min(max($summary['participation'], 0), 100) }}%"></div>
            </div>
        </div>
    </div>

    <div class="card mt-5 p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-bold uppercase tracking-wide text-[#8c5a26] dark:text-[#d7a764]">Perolehan Suara per Kandidat</h2>
            <p class="text-xs text-[#6e4e35] dark:text-[#bfa177]">Diperbarui: <span id="stat-updated" class="tabular-nums">{{ \App\Support\DualTime::clock(now()) }}</span></p>
        </div>

        <div id="candidate-bars" class="mt-4 space-y-4">
            @foreach ($summary['candidates'] as $candidate)
                <div data-row="{{ $candidate['id'] }}" data-leading="{{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'true' : 'false' }}"
                     class="lead-row rounded-xl p-3 transition-colors duration-500">
                    <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                        <div class="flex min-w-0 items-center gap-3">
                            @if ($candidate['photo_url'])
                                <img src="{{ $candidate['photo_url'] }}" alt="{{ $candidate['name'] }}"
                                     class="h-10 w-10 shrink-0 rounded-xl object-cover object-[50%_25%] ring-2 ring-[#d7a764]/50">
                            @endif
                            <p class="min-w-0 font-semibold text-[#2b1608] dark:text-[#faeed7]">
                                <span class="text-[#8c5a26] dark:text-[#d7a764]">No. {{ $candidate['number'] }}</span> &middot; {{ $candidate['name'] }}
                            </p>
                        </div>
                        <p class="whitespace-nowrap tabular-nums">
                            <span data-votes class="font-bold text-[#2b1608] dark:text-[#fae2a8]">{{ $candidate['votes'] }}</span>
                            <span class="text-xs text-[#6e4e35] dark:text-[#bfa177]">(<span data-percentage>{{ $candidate['percentage'] }}</span>%)</span>
                        </p>
                    </div>
                    <div class="bar">
                        <div data-bar class="bar-fill" style="width: {{ min(max($candidate['percentage'], 0), 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($summary['candidates']->isEmpty())
            <p class="mt-4 text-sm text-[#6e4e35] dark:text-[#bfa177]">Belum ada kandidat terdaftar.</p>
        @endif
    </div>

    <div class="card mt-5 p-5">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#c8964e]/35 pb-4 dark:border-[#d7a764]/20">
            <div>
                <h2 class="text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Konfirmasi Persentase Hasil Publik</h2>
                <p class="mt-0.5 text-xs text-[#6e4e35] dark:text-[#c7a87d]">
                    Layar publik (/dashboard) menampilkan jumlah suara masuk secara langsung (real-time). Setelah pemilihan selesai, konfirmasi di sini untuk menampilkan persentase resmi ke publik (cara hitung tetap internal di panel panitia).
                </p>
            </div>
            @if ($summary['confirmed'])
                <span class="badge bg-emerald-100 text-emerald-700">Sudah Dikonfirmasi &amp; Publik</span>
            @elseif ($canConfirm)
                <span class="badge bg-amber-100 text-amber-800">Menunggu Konfirmasi</span>
            @else
                <span class="badge bg-[#faf1e1] text-[#6e4e35] ring-1 ring-[#c8964e]/35 dark:bg-[#2a1508] dark:text-[#d9bd93]">Pemilihan Belum Selesai</span>
            @endif
        </div>

        @if (! $canConfirm)
            <div class="mt-4 rounded-xl border border-[#c8964e]/30 bg-[#faf1e1]/75 p-4 text-sm text-[#4a2810] dark:border-[#d7a764]/20 dark:bg-[#29160a] dark:text-[#dfcaa6]">
                Konfirmasi perhitungan persentase akan aktif otomatis setelah pemilihan berakhir
                (waktu berakhir pada <span class="font-semibold">{{ \App\Support\DualTime::format($election->end_time) }}</span>
                atau seluruh <span class="font-semibold">{{ number_format($summary['total_voters'], 0, ',', '.') }}</span> pemilih telah menggunakan hak pilih).
            </div>
        @else
            @if ($summary['confirmed'] && $summary['confirmation'])
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800 dark:border-emerald-500/30">
                    <div>
                        <p class="font-bold">Persentase resmi sedang ditampilkan di layar publik.</p>
                        <p class="mt-0.5">
                            Metode internal: <span class="font-semibold">{{ $summary['confirmation']['mode_label'] }}</span>
                            &middot; Pembagi: {{ number_format($summary['confirmation']['denominator'], 0, ',', '.') }} suara
                            &middot; Oleh {{ $summary['confirmation']['confirmed_by'] }} ({{ $summary['confirmation']['confirmed_at'] }})
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('public.dashboard') }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                            Lihat Layar Publik &#8599;
                        </a>
                        <form method="POST" action="{{ route('admin.results.unconfirm') }}"
                              data-confirm="Tarik kembali pengesahan persentase resmi? Layar publik akan kembali menyembunyikan persentase dan hanya menampilkan jumlah suara masuk.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm">Tarik Pengesahan</button>
                        </form>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.results.confirm') }}" class="mt-4 space-y-4"
                  data-confirm="Konfirmasi persentase resmi dan tampilkan pada layar publik (/dashboard)?">
                @csrf

                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition hover:border-[#b67926] {{ $selectedMode === 'system' ? 'border-[#b67926] bg-[#faebd0]/75 dark:border-[#d7a764] dark:bg-[#d7a764]/15' : 'border-[#c8964e]/45 dark:border-[#d7a764]/25' }}" data-mode-card="system">
                        <input type="radio" name="mode" value="system" @checked($selectedMode === 'system')
                               class="mt-1 text-[#9a5b13] accent-[#9a5b13] focus:ring-[#c8964e]" data-calc-mode>
                        <span>
                            <span class="block text-sm font-bold text-[#2b1608] dark:text-[#fae2a8]">Hitung Otomatis Sistem</span>
                            <span class="mt-0.5 block text-xs text-[#6e4e35] dark:text-[#c7a87d]">Sistem menghitung persentase langsung dari suara masuk &divide; total pembagi &times; 100%.</span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition hover:border-[#b67926] {{ $selectedMode === 'manual' ? 'border-[#b67926] bg-[#faebd0]/75 dark:border-[#d7a764] dark:bg-[#d7a764]/15' : 'border-[#c8964e]/45 dark:border-[#d7a764]/25' }}" data-mode-card="manual">
                        <input type="radio" name="mode" value="manual" @checked($selectedMode === 'manual')
                               class="mt-1 text-[#9a5b13] accent-[#9a5b13] focus:ring-[#c8964e]" data-calc-mode>
                        <span>
                            <span class="block text-sm font-bold text-[#2b1608] dark:text-[#fae2a8]">Perhitungan Manual Panitia</span>
                            <span class="mt-0.5 block text-xs text-[#6e4e35] dark:text-[#c7a87d]">Isi atau sesuaikan persentase resmi tiap kandidat secara manual dan cantumkan keterangannya.</span>
                        </span>
                    </label>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="denominator" class="label">Total Pembagi Suara</label>
                        <input id="denominator" type="number" name="denominator" min="1" max="10000000"
                               value="{{ $defaultDenominator > 0 ? $defaultDenominator : '' }}"
                               placeholder="{{ $summary['votes_cast'] }}" class="input" data-calc-denominator>
                        <p class="hint">Bawaan: {{ number_format($summary['votes_cast'], 0, ',', '.') }} total suara masuk sebagai dasar hitung internal.</p>
                    </div>
                    <div class="flex flex-col justify-end">
                        <div class="flex items-center justify-between rounded-xl border border-[#c8964e]/35 bg-[#faf1e1]/75 px-4 py-3 text-sm dark:border-[#d7a764]/20 dark:bg-[#29160a]">
                            <span class="text-[#4a2810] dark:text-[#dfcaa6]">Total Persentase Terkonfirmasi</span>
                            <span id="calc-total-pct" class="font-bold tabular-nums text-[#9a5b13] dark:text-[#f4c586]">0%</span>
                        </div>
                        <button type="button" id="copy-system-pct" class="btn-secondary btn-sm mt-2 self-start {{ $selectedMode === 'manual' ? '' : 'hidden' }}">
                            Salin dari Hitungan Sistem
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-[#c8964e]/40 dark:border-[#d7a764]/25">
                    <table class="min-w-full divide-y divide-[#c8964e]/30 dark:divide-[#d7a764]/20">
                        <thead class="bg-[#faf1e1] dark:bg-[#29160a]">
                            <tr>
                                <th scope="col" class="table-th">Calon Ketua</th>
                                <th scope="col" class="table-th text-right">Suara</th>
                                <th scope="col" class="table-th text-right">Hitungan Sistem</th>
                                <th scope="col" class="table-th text-right">Persentase Resmi (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#c8964e]/20 bg-[#fffdf9] dark:divide-[#d7a764]/15 dark:bg-[#1f1007]">
                            @foreach ($summary['candidates'] as $candidate)
                                @php
                                    $cid = (string) $candidate['id'];
                                    $initialManual = old("percentages.{$cid}", $candidate['official_percentage'] ?? $candidate['percentage']);
                                @endphp
                                <tr data-calc-row="{{ $cid }}" data-votes="{{ $candidate['votes'] }}">
                                    <td class="table-td font-semibold text-[#2b1608] dark:text-[#faeed7]">
                                        No. {{ $candidate['number'] }} &middot; {{ $candidate['name'] }}
                                    </td>
                                    <td class="table-td text-right tabular-nums">
                                        {{ number_format($candidate['votes'], 0, ',', '.') }}
                                    </td>
                                    <td class="table-td text-right tabular-nums text-[#6e4e35] dark:text-[#bfa177]">
                                        <span data-sys-pct>{{ $candidate['percentage'] }}</span>%
                                    </td>
                                    <td class="table-td text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <input type="number" step="0.01" min="0" max="100"
                                                   name="percentages[{{ $cid }}]"
                                                   value="{{ $initialManual }}"
                                                   data-manual-input
                                                   aria-label="Persentase {{ $candidate['name'] }}"
                                                   class="input !min-h-[38px] w-28 text-right font-semibold tabular-nums">
                                            <span class="text-xs font-semibold text-[#6e4e35] dark:text-[#bfa177]">%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div>
                    <label for="note" class="label">Catatan Transparansi Perhitungan <span class="font-normal text-[#8c5a26]/75">(opsional)</span></label>
                    <textarea id="note" name="note" rows="2" maxlength="1000" class="input"
                              placeholder="Contoh: Dihitung berdasarkan seluruh suara sah masuk sesuai berita acara KPU PPI Sakarya.">{{ old('note', $election->results_note) }}</textarea>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
                    <button type="submit" class="btn-primary">
                        {{ $summary['confirmed'] ? 'Perbarui & Tampilkan Persentase' : 'Konfirmasi & Tampilkan Persentase' }}
                    </button>
                    <span class="text-xs text-[#6e4e35] dark:text-[#bfa177]">Layar publik (/dashboard) hanya menampilkan suara masuk dan persentase resmi, tanpa cara hitung.</span>
                </div>
            </form>
        @endif
    </div>

    <div class="mt-5 grid gap-3 sm:grid-cols-3">
        <a href="{{ route('admin.voters.index') }}" class="card flex items-center justify-between p-4 transition hover:border-[#b67926] hover:shadow-md">
            <span class="text-sm font-semibold text-[#4a2810] dark:text-[#faeed7]">Kelola Pemilih</span>
            <span class="text-[#9a5b13] dark:text-[#f4c586]" aria-hidden="true">&rarr;</span>
        </a>
        <a href="{{ route('admin.candidates.index') }}" class="card flex items-center justify-between p-4 transition hover:border-[#b67926] hover:shadow-md">
            <span class="text-sm font-semibold text-[#4a2810] dark:text-[#faeed7]">Kelola Kandidat</span>
            <span class="text-[#9a5b13] dark:text-[#f4c586]" aria-hidden="true">&rarr;</span>
        </a>
        <a href="{{ route('admin.site.edit') }}" class="card flex items-center justify-between p-4 transition hover:border-[#b67926] hover:shadow-md">
            <span class="text-sm font-semibold text-[#4a2810] dark:text-[#faeed7]">Ubah Tampilan Situs</span>
            <span class="text-[#9a5b13] dark:text-[#f4c586]" aria-hidden="true">&rarr;</span>
        </a>
    </div>

    <p id="stats-live" class="sr-only" role="status" aria-live="polite"></p>
@endsection

@push('scripts')
    <script>
        const statsUrl = @json(route('admin.dashboard.stats'));
        const initiallyCanConfirm = @json($canConfirm);
        const numberFormat = (value) => new Intl.NumberFormat('id-ID').format(value);
        const liveStatus = document.getElementById('stats-live');

        async function refreshStats() {
            if (document.hidden) return;

            try {
                const response = await fetch(statsUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
                if (!response.ok) return;

                const data = await response.json();

                if (Boolean(data.can_confirm) !== initiallyCanConfirm) {
                    window.location.reload();
                    return;
                }

                document.getElementById('stat-voters').textContent = numberFormat(data.total_voters);
                document.getElementById('stat-votes').textContent = numberFormat(data.votes_cast);
                document.getElementById('stat-participation').textContent = `${data.participation}%`;
                document.getElementById('stat-participation-bar').style.width = `${Math.min(Math.max(data.participation, 0), 100)}%`;

                const now = new Date();
                const fmt = (tz) => now.toLocaleTimeString('id-ID', { hour12: false, timeZone: tz });
                document.getElementById('stat-updated').textContent = `${fmt('Europe/Istanbul')} TRT / ${fmt('Asia/Jakarta')} WIB`;

                const topVotes = Math.max(0, ...data.candidates.map((candidate) => candidate.votes));

                data.candidates.forEach((candidate) => {
                    const row = document.querySelector(`[data-row="${candidate.id}"]`);
                    if (!row) return;

                    row.querySelector('[data-votes]').textContent = numberFormat(candidate.votes);
                    row.querySelector('[data-percentage]').textContent = candidate.percentage;
                    row.querySelector('[data-bar]').style.width = `${Math.min(Math.max(candidate.percentage, 0), 100)}%`;
                    row.dataset.leading = String(topVotes > 0 && candidate.votes === topVotes);
                });

                liveStatus.textContent = 'Statistik diperbarui.';
            } catch (error) {
                // Abaikan gangguan sementara; coba lagi pada interval berikutnya.
            }
        }

        window.setInterval(refreshStats, 10000);

        const modeRadios = Array.from(document.querySelectorAll('[data-calc-mode]'));
        const denomInput = document.querySelector('[data-calc-denominator]');
        const calcRows = Array.from(document.querySelectorAll('[data-calc-row]'));
        const totalPctEl = document.getElementById('calc-total-pct');
        const copySystemBtn = document.getElementById('copy-system-pct');

        const syncCalculationPreview = (forceSystemFill = false) => {
            if (!modeRadios.length || !totalPctEl) return;

            const mode = modeRadios.find((r) => r.checked)?.value || 'system';
            const denom = Math.max(0, Number(denomInput?.value || 0));

            document.querySelectorAll('[data-mode-card]').forEach((card) => {
                const active = card.dataset.modeCard === mode;
                card.classList.toggle('border-[#b67926]', active);
                card.classList.toggle('bg-[#faebd0]/75', active);
                card.classList.toggle('border-[#c8964e]/45', !active);
            });

            if (copySystemBtn) {
                copySystemBtn.classList.toggle('hidden', mode !== 'manual');
            }

            let sum = 0;
            calcRows.forEach((row) => {
                const votes = Number(row.dataset.votes || 0);
                const sysPct = denom > 0 ? Math.round((votes / denom) * 10000) / 100 : 0;
                const sysEl = row.querySelector('[data-sys-pct]');
                if (sysEl) sysEl.textContent = String(sysPct);

                const input = row.querySelector('[data-manual-input]');
                if (input) {
                    input.readOnly = mode === 'system';
                    input.classList.toggle('bg-[#faf1e1]/75', mode === 'system');
                    if (mode === 'system' || forceSystemFill) {
                        input.value = String(sysPct);
                    }
                    sum += Number(input.value || 0);
                }
            });

            totalPctEl.textContent = `${(Math.round(sum * 100) / 100).toFixed(2)}%`;
        };

        modeRadios.forEach((radio) => radio.addEventListener('change', () => syncCalculationPreview(false)));
        denomInput?.addEventListener('input', () => syncCalculationPreview(false));
        calcRows.forEach((row) => {
            row.querySelector('[data-manual-input]')?.addEventListener('input', () => syncCalculationPreview(false));
        });
        copySystemBtn?.addEventListener('click', () => syncCalculationPreview(true));
        syncCalculationPreview(false);
    </script>
@endpush
