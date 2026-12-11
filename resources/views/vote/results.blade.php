@extends('layouts.voter')

@section('title', 'Hasil Pemilihan')

@section('content')
    @php($topVotes = (int) $summary['candidates']->max('votes'))

    <div class="card p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold tracking-tight text-slate-900">Hasil Sementara</h2>
                <p class="text-xs text-slate-500">{{ $settings->election_title }}</p>
            </div>
            <span class="badge bg-indigo-100 text-indigo-700">{{ $summary['votes_cast'] }} suara</span>
        </div>

        <div class="mt-4 space-y-3">
            @foreach ($summary['candidates'] as $candidate)
                <div class="rounded-xl p-3 {{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'bg-emerald-50' : '' }}">
                    <div class="mb-1.5 flex items-baseline justify-between gap-3 text-sm">
                        <p class="min-w-0 font-semibold text-slate-800">
                            <span class="text-slate-400">No. {{ $candidate['number'] }}</span> &middot; {{ $candidate['name'] }}
                            @if ($candidate['vice_name'])
                                <span class="font-normal text-slate-500">&amp; {{ $candidate['vice_name'] }}</span>
                            @endif
                        </p>
                        <p class="whitespace-nowrap font-semibold tabular-nums text-slate-900">
                            {{ $candidate['votes'] }}
                            <span class="text-xs font-normal text-slate-500">({{ $candidate['percentage'] }}%)</span>
                        </p>
                    </div>
                    <div class="bar">
                        <div class="bar-fill {{ $topVotes > 0 && $candidate['votes'] === $topVotes ? 'bg-emerald-500' : '' }}"
                             style="width: {{ min(max($candidate['percentage'], 0), 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="mt-4 border-t border-slate-100 pt-4 text-xs leading-relaxed text-slate-500">
            Partisipasi pemilih: {{ $summary['voted_voters'] }} dari {{ $summary['total_voters'] }} pemilih
            ({{ $summary['participation'] }}%).
        </p>
    </div>

    <a href="{{ route('vote.done') }}" class="btn-secondary mt-4 w-full">Kembali</a>
@endsection
