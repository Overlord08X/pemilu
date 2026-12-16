@extends('layouts.app')

@section('title', 'Laporan Hasil')

@section('content')
    <style>
        @media print {
            body { background: #fff !important; color: #0f172a !important; }
            aside, header, footer, .no-print { display: none !important; }
            main { padding: 0 !important; }
            .print-card { border: 1px solid #cbd5e1 !important; box-shadow: none !important; background: #fff !important; }
            /* Mode gelap tetap harus tercetak hitam di atas putih. */
            .dark .print-card,
            .dark .print-card * { color: #0f172a !important; border-color: #cbd5e1 !important; }
            .dark .print-card .bg-slate-50 { background-color: #f8fafc !important; }
        }
    </style>

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 no-print">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Laporan Hasil Pemilihan</h1>
            <p class="text-sm text-slate-500">Cetak sebagai PDF melalui dialog cetak browser.</p>
        </div>
        <div class="flex flex-wrap items-end gap-2">
            <form method="GET" action="{{ route('superadmin.report.index') }}" class="flex items-end gap-2">
                <div>
                    <label for="election_id" class="label">Pemilihan</label>
                    <select id="election_id" name="election_id" class="input min-w-[16rem]"
                            onchange="this.form.requestSubmit()">
                        @foreach ($elections as $option)
                            <option value="{{ $option->id }}" @selected($option->id === $settings->id)>
                                {{ $option->election_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <noscript><button type="submit" class="btn-secondary">Tampilkan</button></noscript>
            </form>
            <button type="button" onclick="window.print()" class="btn-primary">Cetak / Simpan PDF</button>
            <a href="{{ route('superadmin.report.csv', ['election_id' => $settings->id]) }}" class="btn-secondary">Unduh CSV</a>
        </div>
    </div>

    <div class="card print-card max-w-3xl p-6">
        @php
            $site ??= \App\Models\SiteSetting::current();
        @endphp
        <div class="border-b border-slate-200 pb-4 text-center">
            <img src="{{ $site->logoUrl() }}"
                 alt="Logo {{ $site->site_name }}"
                 class="mx-auto mb-3 h-16 w-16 rounded-full bg-white object-contain ring-1 ring-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $site->site_name }}</p>
            <h2 class="mt-0.5 text-lg font-bold text-slate-900">{{ $settings->election_title }}</h2>
            @if ($settings->description)
                <p class="mt-1 text-sm text-slate-600">{{ $settings->description }}</p>
            @endif
            <p class="mt-2 text-xs text-slate-500">
                Periode: {{ \App\Support\DualTime::range($settings->start_time, $settings->end_time) }}
            </p>
        </div>

        <div class="mt-4 grid gap-3 text-center sm:grid-cols-3">
            <div class="rounded-lg bg-slate-50 p-3">
                <p class="text-xs text-slate-500">Total Pemilih</p>
                <p class="text-xl font-bold text-slate-900">{{ number_format($summary['total_voters'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3">
                <p class="text-xs text-slate-500">Suara Sah</p>
                <p class="text-xl font-bold text-slate-900">{{ number_format($summary['votes_cast'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 p-3">
                <p class="text-xs text-slate-500">Partisipasi</p>
                <p class="text-xl font-bold text-slate-900">{{ $summary['participation'] }}%</p>
            </div>
        </div>

        <table class="mt-6 min-w-full divide-y divide-slate-200 text-sm">
            <thead>
                <tr>
                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">No.</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold uppercase text-slate-500">Calon Ketua</th>
                    <th class="px-3 py-2 text-right text-xs font-semibold uppercase text-slate-500">Suara</th>
                    <th class="px-3 py-2 text-right text-xs font-semibold uppercase text-slate-500">Persentase</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($summary['candidates'] as $candidate)
                    @php
                        $pct = $summary['confirmed'] ? ($candidate['official_percentage'] ?? $candidate['percentage']) : $candidate['percentage'];
                    @endphp
                    <tr>
                        <td class="px-3 py-2 font-semibold text-slate-900">{{ $candidate['number'] }}</td>
                        <td class="px-3 py-2 text-slate-700">{{ $candidate['name'] }}</td>
                        <td class="px-3 py-2 text-right font-semibold text-slate-900">{{ number_format($candidate['votes'], 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right text-slate-700">{{ $pct }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($summary['confirmed'] && $summary['confirmation'])
            <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">
                <span class="font-semibold text-slate-800">{{ $summary['confirmation']['mode_label'] }}</span>
                &middot; Pembagi: {{ number_format($summary['confirmation']['denominator'], 0, ',', '.') }} suara
                &middot; Disahkan oleh {{ $summary['confirmation']['confirmed_by'] }} ({{ $summary['confirmation']['confirmed_at'] }})
                @if ($summary['confirmation']['note'])
                    <br>Catatan: {{ $summary['confirmation']['note'] }}
                @endif
            </div>
        @endif

        <div class="mt-6 flex flex-wrap items-end justify-between gap-4 text-xs text-slate-500">
            <p>Dicetak pada {{ \App\Support\DualTime::format($generatedAt) }}</p>
            <div class="text-center">
                <p>Panitia Pemilihan</p>
                <div class="mt-10 border-t border-slate-400 pt-1">Tanda Tangan</div>
            </div>
        </div>
    </div>
@endsection
