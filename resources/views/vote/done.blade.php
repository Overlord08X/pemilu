@extends('layouts.voter')

@section('title', 'Bukti Telah Memilih')

@section('content')
    <div class="card p-6 text-center sm:p-8">
        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                 class="h-8 w-8" aria-hidden="true">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
        </span>

        <h2 class="mt-4 text-xl font-bold tracking-tight text-slate-900">Bukti Telah Memilih</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
            Suara Anda telah tercatat. Pilihan Anda dirahasiakan dan tidak dapat diubah.
        </p>

        <dl class="mt-6 rounded-xl bg-slate-50 p-4 text-left text-sm">
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Nama Pemilih</dt>
                <dd class="font-semibold text-slate-900">{{ auth()->user()->name }}</dd>
            </div>
            <div class="mt-3 border-t border-slate-200/70 pt-3">
                <dt class="text-xs uppercase tracking-wide text-slate-500">Waktu Memilih</dt>
                <dd class="font-semibold tabular-nums text-slate-900">
                    {{ $votedAt ? \App\Support\DualTime::format($votedAt, 'd F Y, H:i:s') : '-' }}
                </dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
            @if ($showResults)
                <a href="{{ route('results') }}" class="btn-primary">Lihat Hasil Sementara</a>
                <a href="{{ route('public.dashboard') }}" class="btn-secondary">Layar Live</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary w-full">Keluar</button>
            </form>
        </div>

        <p class="mt-5 text-xs text-slate-400">
            Simpan tangkapan layar halaman ini sebagai bukti partisipasi Anda.
        </p>
    </div>
@endsection
