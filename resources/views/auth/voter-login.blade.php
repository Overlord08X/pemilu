@extends('layouts.guest')

@php
    $site ??= \App\Models\SiteSetting::current();
@endphp

@section('inline-errors', '1')
@section('title', 'Masuk Memilih')
@section('subtitle', $site->voter_login_subtitle)

@section('content')
    @isset($settings)
        <div class="mb-5 rounded-xl border border-[#c8964e]/45 bg-[#faf1e1] px-3.5 py-2.5 text-center dark:border-[#d7a764]/30 dark:bg-[#2a1508]">
            <p class="text-xs font-bold uppercase tracking-wider text-[#8c5a26] dark:text-[#d7a764]">Pemilihan</p>
            <p class="mt-0.5 text-sm font-bold text-[#2b1608] dark:text-[#fae2a8]">{{ $settings->election_title }}</p>
            <p class="mt-1 text-xs text-[#6e4e35] dark:text-[#d9bd93]">{{ \App\Support\DualTime::range($settings->start_time, $settings->end_time, 'd M Y') }}</p>
        </div>
    @endisset

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" aria-labelledby="token-heading">
        @csrf

        <div>
            <h2 id="token-heading" class="label mb-1 text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Token Pemilih</h2>
            {{-- Petunjuk di atas input agar tidak tertutup keyboard/autofill di ponsel. --}}
            <p id="token-hint" class="hint mb-2">
                8 karakter huruf dan angka, tanpa spasi. Contoh: <span class="font-mono font-semibold text-[#5c3614] dark:text-[#eed09d]">K7QM2XPD</span>
            </p>
            <input id="token" name="token" value="{{ old('token') }}" maxlength="8" required autofocus
                   autocomplete="off" autocapitalize="characters" autocorrect="off" spellcheck="false"
                   enterkeyhint="go" pattern="[A-Za-z0-9]{8}" aria-describedby="token-hint"
                   class="input h-16 text-center font-mono text-2xl font-bold uppercase tracking-[0.4em] placeholder:tracking-[0.4em] placeholder:text-[#bfa382] dark:placeholder:text-[#7c5c3e]"
                   placeholder="XXXXXXXX">
            @error('token')
                <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-sm font-medium text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Masuk &amp; Mulai Memilih</button>
    </form>

    <p class="mt-4 whitespace-pre-line text-center text-xs leading-relaxed text-[#6e4e35] dark:text-[#c7a87d]">
        {{ $site->voter_login_note }}
    </p>

    <div class="mt-5 border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
        <a href="{{ route('public.dashboard') }}" class="btn-secondary w-full">Lihat Hasil Pemilihan</a>
    </div>

    <div class="mt-4 text-center">
        <a href="{{ route('staff.login') }}" class="text-xs font-semibold text-[#8c5a26] underline decoration-[#c8964e]/60 underline-offset-4 transition hover:text-[#4a2810] dark:text-[#d7a764] dark:hover:text-[#fae2a8]">
            Masuk sebagai admin
        </a>
    </div>
@endsection
