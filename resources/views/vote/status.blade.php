@extends('layouts.voter')

@section('title', 'Status Pemungutan Suara')

@section('content')
    @php
        $isNotStarted = $state === 'not_started';
        $isEnded = $state === 'ended';
        $tone = $isNotStarted
            ? 'bg-amber-100 text-amber-800 ring-1 ring-[#c8964e]/40 dark:bg-amber-500/20 dark:text-amber-300'
            : ($isEnded
                ? 'bg-[#351c0a]/10 text-[#4a2810] ring-1 ring-[#c8964e]/40 dark:bg-[#d7a764]/20 dark:text-[#fae2a8]'
                : 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300');
        $title = $isNotStarted
            ? 'Pemungutan Suara Belum Dimulai'
            : ($isEnded ? 'Pemungutan Suara Telah Berakhir' : 'Pemungutan Suara Ditutup');
        $message = $isNotStarted
            ? 'Silakan kembali pada waktu yang telah dijadwalkan.'
            : ($isEnded
                ? ($settings->ended_early_at
                    ? 'Seluruh pemilih terdaftar telah menggunakan hak pilih sehingga pemungutan suara berakhir lebih awal.'
                    : 'Terima kasih atas partisipasi Anda dalam pemilihan ini.')
                : 'Pemungutan suara sedang ditutup sementara oleh panitia.');
    @endphp

    <div class="card p-6 text-center sm:p-8">
        <span class="badge {{ $tone }}">Status</span>
        <h2 class="mt-3 text-xl font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8]">{{ $title }}</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-[#6e4e35] dark:text-[#dfcaa6]">{{ $message }}</p>

        <dl class="mx-auto mt-6 max-w-md space-y-3 rounded-xl border border-[#c8964e]/40 bg-[#faf1e1]/75 p-4 text-left text-sm dark:border-[#d7a764]/25 dark:bg-[#29160a]">
            <div class="flex items-start justify-between gap-4">
                <dt class="shrink-0 font-semibold text-[#8c5a26] dark:text-[#d7a764]">Mulai</dt>
                <dd class="text-right font-semibold tabular-nums text-[#2b1608] dark:text-[#faeed7]">{{ \App\Support\DualTime::format($settings->start_time) }}</dd>
            </div>
            <div class="flex items-start justify-between gap-4 border-t border-[#c8964e]/30 pt-3 dark:border-[#d7a764]/20">
                <dt class="shrink-0 font-semibold text-[#8c5a26] dark:text-[#d7a764]">Selesai</dt>
                <dd class="text-right font-semibold tabular-nums text-[#2b1608] dark:text-[#faeed7]">{{ \App\Support\DualTime::format($settings->end_time) }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap justify-center gap-2">
            @if ($settings->show_live_results)
                <a href="{{ route('public.dashboard') }}" class="btn-primary">Lihat Layar Live (/dashboard)</a>
            @endif
            <a href="{{ route('vote.index') }}" class="btn-secondary">Muat Ulang Halaman</a>
        </div>
    </div>
@endsection
