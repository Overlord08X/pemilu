@extends('layouts.voter')

@section('title', 'Hasil Pemilihan')

@section('content')
    @php
        $topVotes = (int) $summary['candidates']->max('votes');
        $confirmed = (bool) ($summary['confirmed'] ?? false);
    @endphp

    <div class="card p-5 sm:p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8]">
                    {{ $confirmed ? 'Hasil Resmi Pemilihan' : 'Perolehan Suara Langsung (Real-Time)' }}
                </h2>
                <p class="text-xs text-[#6e4e35] dark:text-[#c7a87d]">{{ $settings->election_title }}</p>
            </div>
            <span class="badge bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45 dark:bg-[#d7a764]/20 dark:text-[#fae2a8]">{{ number_format($summary['votes_cast'], 0, ',', '.') }} suara</span>
        </div>

        <div class="mt-4 space-y-3">
            @foreach ($summary['candidates'] as $candidate)
                <div class="rounded-xl p-3 transition {{ $confirmed && $topVotes > 0 && $candidate['votes'] === $topVotes ? 'border border-[#b67926]/65 bg-gradient-to-r from-[#fffdf7] to-[#faebd0] dark:border-[#d7a764]/45 dark:from-[#29160a] dark:to-[#381d0a]' : 'border border-[#c8964e]/25 bg-[#fffdf9]/70 dark:border-[#d7a764]/15 dark:bg-[#221107]' }}">
                    <div class="flex items-center justify-between gap-3 text-sm {{ $confirmed ? 'mb-1.5' : '' }}">
                        <div class="flex min-w-0 items-center gap-3">
                            @if ($candidate['photo_url'])
                                <img src="{{ $candidate['photo_url'] }}" alt="{{ $candidate['name'] }}"
                                     class="h-11 w-11 shrink-0 rounded-xl object-cover object-[50%_25%] ring-2 ring-[#d7a764]/50">
                            @else
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#faf1e1] text-sm font-bold text-[#6e3d16] ring-1 ring-[#c8964e]/40 dark:bg-[#2a1508] dark:text-[#f4c586]">
                                    {{ $candidate['number'] }}
                                </span>
                            @endif
                            <p class="min-w-0 font-semibold text-[#2b1608] dark:text-[#fae2a8]">
                                <span class="text-[#8c5a26] dark:text-[#d7a764]">No. {{ $candidate['number'] }}</span> &middot; {{ $candidate['name'] }}
                            </p>
                        </div>
                        <p class="whitespace-nowrap font-bold tabular-nums text-[#2b1608] dark:text-[#faeed7]">
                            {{ number_format($candidate['votes'], 0, ',', '.') }} suara
                            @if ($confirmed && $candidate['percentage'] !== null)
                                <span class="text-xs font-bold text-[#9a5b13] dark:text-[#f4c586]">({{ $candidate['percentage'] }}%)</span>
                            @endif
                        </p>
                    </div>
                    @if ($confirmed && $candidate['percentage'] !== null)
                        <div class="bar">
                            <div class="bar-fill"
                                 style="width: {{ min(max((float) $candidate['percentage'], 0), 100) }}%"></div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <p class="mt-4 border-t border-[#c8964e]/35 pt-4 text-xs leading-relaxed text-[#6e4e35] dark:border-[#d7a764]/20 dark:text-[#c7a87d]">
            Suara masuk: {{ number_format($summary['voted_voters'], 0, ',', '.') }} dari {{ number_format($summary['total_voters'], 0, ',', '.') }} pemilih{{ ($confirmed && $summary['participation'] !== null) ? ' (' . $summary['participation'] . '%)' : '' }}.
            @if ($confirmed)
                Persentase resmi telah dikonfirmasi panitia.
            @else
                Persentase ditampilkan setelah pemilihan berakhir dan dikonfirmasi panitia.
            @endif
        </p>
    </div>

    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
        <a href="{{ route('public.dashboard') }}" class="btn-primary flex-1">Buka Layar Live (/dashboard)</a>
        <a href="{{ route('vote.done') }}" class="btn-secondary flex-1">Kembali</a>
    </div>
@endsection
