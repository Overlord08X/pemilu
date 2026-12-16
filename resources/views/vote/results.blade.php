@extends('layouts.voter')

@section('title', 'Hasil Pemilihan')

@section('content')
    @php
        $topVotes = (int) $summary['candidates']->max('votes');
        $confirmed = (bool) ($summary['confirmed'] ?? false);
        $confirmation = $summary['confirmation'] ?? null;
    @endphp

    <div class="card p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold tracking-tight text-slate-900">
                    {{ $confirmed ? 'Hasil Resmi Pemilihan' : 'Jumlah Suara Masuk Sementara' }}
                </h2>
                <p class="text-xs text-slate-500">{{ $settings->election_title }}</p>
            </div>
            <span class="badge bg-indigo-100 text-indigo-700">{{ $summary['votes_cast'] }} suara</span>
        </div>

        <div class="mt-4 space-y-3">
            @foreach ($summary['candidates'] as $candidate)
                <div class="rounded-xl p-3 {{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'bg-emerald-50' : '' }}">
                    <div class="flex items-center justify-between gap-3 text-sm {{ $confirmed ? 'mb-1.5' : '' }}">
                        <div class="flex min-w-0 items-center gap-3">
                            @if ($candidate['photo_url'])
                                <img src="{{ $candidate['photo_url'] }}" alt="{{ $candidate['name'] }}"
                                     class="h-11 w-11 shrink-0 rounded-xl object-cover object-[50%_25%] ring-1 ring-slate-200">
                            @else
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-sm font-bold text-slate-600">
                                    {{ $candidate['number'] }}
                                </span>
                            @endif
                            <p class="min-w-0 font-semibold text-slate-800">
                                <span class="text-slate-400">No. {{ $candidate['number'] }}</span> &middot; {{ $candidate['name'] }}
                            </p>
                        </div>
                        <p class="whitespace-nowrap font-semibold tabular-nums text-slate-900">
                            {{ number_format($candidate['votes'], 0, ',', '.') }} suara
                            @if ($confirmed)
                                <span class="text-xs font-normal text-slate-500">({{ $candidate['percentage'] }}%)</span>
                            @endif
                        </p>
                    </div>
                    @if ($confirmed)
                        <div class="bar">
                            <div class="bar-fill {{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'bg-emerald-500' : '' }}"
                                 style="width: {{ min(max((float) $candidate['percentage'], 0), 100) }}%"></div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <p class="mt-4 border-t border-slate-100 pt-4 text-xs leading-relaxed text-slate-500">
            Suara masuk: {{ number_format($summary['voted_voters'], 0, ',', '.') }} dari {{ number_format($summary['total_voters'], 0, ',', '.') }} pemilih
            @if ($confirmed)
                ({{ $summary['participation'] }}%). Disahkan oleh {{ $confirmation['confirmed_by'] }} ({{ $confirmation['mode_label'] }}).
            @else
                &middot; Persentase resmi akan ditampilkan setelah pemilihan berakhir dan dikonfirmasi panitia.
            @endif
        </p>
    </div>

    <a href="{{ route('vote.done') }}" class="btn-secondary mt-4 w-full">Kembali</a>
@endsection
