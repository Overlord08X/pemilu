@extends('layouts.voter')

@section('title', 'Status Pemungutan Suara')

@section('content')
    @php
        $isNotStarted = $state === 'not_started';
        $isEnded = $state === 'ended';
        $tone = $isNotStarted ? 'bg-amber-100 text-amber-700' : ($isEnded ? 'bg-slate-200 text-slate-700' : 'bg-rose-100 text-rose-700');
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
        <h2 class="mt-3 text-xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">{{ $message }}</p>

        <dl class="mx-auto mt-6 max-w-md space-y-3 rounded-xl bg-slate-50 p-4 text-left text-sm">
            <div class="flex items-start justify-between gap-4">
                <dt class="shrink-0 text-slate-500">Mulai</dt>
                <dd class="text-right font-semibold tabular-nums text-slate-800">{{ \App\Support\DualTime::format($settings->start_time) }}</dd>
            </div>
            <div class="flex items-start justify-between gap-4 border-t border-slate-200/70 pt-3">
                <dt class="shrink-0 text-slate-500">Selesai</dt>
                <dd class="text-right font-semibold tabular-nums text-slate-800">{{ \App\Support\DualTime::format($settings->end_time) }}</dd>
            </div>
        </dl>

        <a href="{{ route('vote.index') }}" class="btn-secondary mt-6">Muat Ulang Halaman</a>
    </div>
@endsection
