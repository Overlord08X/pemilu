@extends('layouts.voter')

@section('title', 'Bukti Telah Memilih')

@section('content')
    <div class="card p-6 text-center sm:p-8">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 ring-4 ring-[#d7a764]/25 dark:bg-emerald-500/20 dark:text-emerald-300">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                 class="h-8 w-8" aria-hidden="true">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
        </span>

        <h2 class="mt-4 text-xl font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8]">Bukti Telah Memilih</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-[#6e4e35] dark:text-[#dfcaa6]">
            Suara Anda telah tercatat. Pilihan Anda dirahasiakan dan tidak dapat diubah.
        </p>

        <dl class="mt-6 rounded-xl border border-[#c8964e]/40 bg-[#faf1e1]/75 p-4 text-left text-sm dark:border-[#d7a764]/25 dark:bg-[#29160a]">
            <div>
                <dt class="text-xs font-bold uppercase tracking-wider text-[#8c5a26] dark:text-[#d7a764]">Nama Pemilih</dt>
                <dd class="mt-0.5 font-semibold text-[#2b1608] dark:text-[#faeed7]">{{ auth()->user()->name }}</dd>
            </div>
            <div class="mt-3 border-t border-[#c8964e]/30 pt-3 dark:border-[#d7a764]/20">
                <dt class="text-xs font-bold uppercase tracking-wider text-[#8c5a26] dark:text-[#d7a764]">Waktu Memilih</dt>
                <dd class="mt-0.5 font-semibold tabular-nums text-[#2b1608] dark:text-[#faeed7]">
                    {{ $votedAt ? \App\Support\DualTime::format($votedAt, 'd F Y, H:i:s') : '-' }}
                </dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
            @if ($showResults)
                <a href="{{ route('results') }}" class="btn-primary">Lihat Perolehan Suara</a>
                <a href="{{ route('public.dashboard') }}" class="btn-secondary">Layar Live Real-Time</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary w-full">Keluar</button>
            </form>
        </div>

        <p class="mt-5 text-xs text-[#6e4e35] dark:text-[#bfa177]">
            Simpan tangkapan layar halaman ini sebagai bukti partisipasi Anda.
        </p>
    </div>
@endsection
