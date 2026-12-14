@extends('layouts.app')

@section('title', 'Dasbor Pemantauan')

@section('content')
    @php($topVotes = (int) $summary['candidates']->max('votes'))

    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Dasbor Pemantauan</h1>
            <p class="text-sm text-slate-500">
                {{ $election->election_title }} &middot; diperbarui otomatis setiap 10 detik.
            </p>
        </div>
        <span class="badge bg-emerald-100 text-emerald-700">
            <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span> Live
        </span>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="stat-card">
            <p class="stat-label">Total Pemilih</p>
            <p id="stat-voters" class="stat-value">{{ number_format($summary['total_voters'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Suara Masuk</p>
            <p id="stat-votes" class="stat-value text-indigo-600">{{ number_format($summary['votes_cast'], 0, ',', '.') }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Partisipasi</p>
            <p id="stat-participation" class="stat-value text-emerald-600">{{ $summary['participation'] }}%</p>
            <div class="bar mt-3">
                <div id="stat-participation-bar" class="bar-fill bg-emerald-500"
                     style="width: {{ min(max($summary['participation'], 0), 100) }}%"></div>
            </div>
        </div>
    </div>

    <div class="card mt-5 p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-bold uppercase tracking-wide text-slate-500">Perolehan Suara per Kandidat</h2>
            <p class="text-xs text-slate-400">Diperbarui: <span id="stat-updated" class="tabular-nums">{{ \App\Support\DualTime::clock(now()) }}</span></p>
        </div>

        <div id="candidate-bars" class="mt-4 space-y-4">
            @foreach ($summary['candidates'] as $candidate)
                <div data-row="{{ $candidate['id'] }}" data-leading="{{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'true' : 'false' }}"
                     class="lead-row rounded-xl p-3 transition-colors duration-500">
                    <div class="mb-1.5 flex items-baseline justify-between gap-3 text-sm">
                        <p class="min-w-0 font-semibold text-slate-800">
                            <span class="text-slate-400">No. {{ $candidate['number'] }}</span> &middot; {{ $candidate['name'] }}
                        </p>
                        <p class="whitespace-nowrap tabular-nums">
                            <span data-votes class="font-bold text-slate-900">{{ $candidate['votes'] }}</span>
                            <span class="text-xs text-slate-500">(<span data-percentage>{{ $candidate['percentage'] }}</span>%)</span>
                        </p>
                    </div>
                    <div class="bar">
                        <div data-bar class="bar-fill" style="width: {{ min(max($candidate['percentage'], 0), 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($summary['candidates']->isEmpty())
            <p class="mt-4 text-sm text-slate-500">Belum ada kandidat terdaftar.</p>
        @endif
    </div>

    <div class="mt-5 grid gap-3 sm:grid-cols-3">
        <a href="{{ route('admin.voters.index') }}" class="card flex items-center justify-between p-4 transition hover:border-indigo-300 hover:shadow">
            <span class="text-sm font-semibold text-slate-700">Kelola Pemilih</span>
            <span class="text-indigo-600" aria-hidden="true">&rarr;</span>
        </a>
        <a href="{{ route('admin.candidates.index') }}" class="card flex items-center justify-between p-4 transition hover:border-indigo-300 hover:shadow">
            <span class="text-sm font-semibold text-slate-700">Kelola Kandidat</span>
            <span class="text-indigo-600" aria-hidden="true">&rarr;</span>
        </a>
        <a href="{{ route('admin.site.edit') }}" class="card flex items-center justify-between p-4 transition hover:border-indigo-300 hover:shadow">
            <span class="text-sm font-semibold text-slate-700">Ubah Tampilan Situs</span>
            <span class="text-indigo-600" aria-hidden="true">&rarr;</span>
        </a>
    </div>

    <p id="stats-live" class="sr-only" role="status" aria-live="polite"></p>
@endsection

@push('scripts')
    <script>
        const statsUrl = @json(route('admin.dashboard.stats'));
        const numberFormat = (value) => new Intl.NumberFormat('id-ID').format(value);
        const liveStatus = document.getElementById('stats-live');

        async function refreshStats() {
            if (document.hidden) return;

            try {
                const response = await fetch(statsUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
                if (!response.ok) return;

                const data = await response.json();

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
                // Abaikan kegagalan sementara; percobaan berikutnya otomatis.
            }
        }

        window.setInterval(refreshStats, 10000);
    </script>
@endpush
