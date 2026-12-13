@extends('layouts.guest')

@section('inline-errors', '1')
@section('title', 'Masuk Memilih')
@section('subtitle', 'Masukkan token pemilih yang diberikan panitia.')

@section('content')
    @isset($settings)
        <div class="mb-5 rounded-xl border border-indigo-100 bg-indigo-50/70 px-3.5 py-2.5 text-center">
            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-500">Pemilihan</p>
            <p class="mt-0.5 text-sm font-bold text-indigo-800">{{ $settings->election_title }}</p>
            <p class="mt-1 text-xs text-indigo-700/80">{{ \App\Support\DualTime::range($settings->start_time, $settings->end_time, 'd M Y') }}</p>
        </div>
    @endisset

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5" aria-labelledby="token-heading">
        @csrf

        <div>
            <h2 id="token-heading" class="label mb-1 text-base font-bold text-slate-900">Token Pemilih</h2>
            {{-- Petunjuk di atas input agar tidak tertutup keyboard/autofill di ponsel. --}}
            <p id="token-hint" class="hint mb-2">
                8 karakter huruf dan angka, tanpa spasi. Contoh: <span class="font-mono font-semibold text-slate-600">K7QM2XPD</span>
            </p>
            <input id="token" name="token" value="{{ old('token') }}" maxlength="8" required autofocus
                   autocomplete="off" autocapitalize="characters" autocorrect="off" spellcheck="false"
                   enterkeyhint="go" pattern="[A-Za-z0-9]{8}" aria-describedby="token-hint"
                   class="input h-16 text-center font-mono text-2xl font-bold uppercase tracking-[0.4em] placeholder:tracking-[0.4em] placeholder:text-slate-300"
                   placeholder="XXXXXXXX">
            @error('token')
                <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-sm font-medium text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Masuk &amp; Mulai Memilih</button>
    </form>

    <p class="mt-4 text-center text-xs leading-relaxed text-slate-500">
        Token hanya dapat digunakan satu kali. Hubungi panitia jika token Anda hilang atau tidak berfungsi.
    </p>

    <div class="mt-5 border-t border-slate-200 pt-4">
        <a href="{{ route('public.dashboard') }}" class="btn-secondary w-full">Lihat Hasil Pemilihan</a>
    </div>

    <div class="mt-4 text-center">
        <a href="{{ route('staff.login') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
            Masuk sebagai admin
        </a>
    </div>
@endsection
