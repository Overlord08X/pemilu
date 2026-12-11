@extends('layouts.guest')

@section('title', 'Masuk Admin')
@section('subtitle', 'Panel pengelola pemilihan.')

@section('content')
    <form method="POST" action="{{ route('staff.login.attempt') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false"
                   enterkeyhint="next" class="input" placeholder="admin@pemilu.tech">
        </div>

        <div>
            <label for="password" class="label">Kata Sandi</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       enterkeyhint="go" class="input pr-14"
                       placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                <button type="button" id="toggle-password" aria-pressed="false" aria-controls="password"
                        class="absolute inset-y-0 right-1 my-auto flex h-9 items-center rounded-lg px-3 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                    Lihat
                </button>
            </div>
        </div>

        <label class="flex items-center gap-2.5 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600 accent-indigo-600">
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-4 text-center">
        <a href="{{ route('home') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
            Kembali ke halaman pemilih
        </a>
    </div>
@endsection

@push('scripts')
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('toggle-password');

        togglePassword.addEventListener('click', () => {
            const show = passwordInput.type === 'password';
            passwordInput.type = show ? 'text' : 'password';
            togglePassword.textContent = show ? 'Sembunyi' : 'Lihat';
            togglePassword.setAttribute('aria-pressed', String(show));
        });
    </script>
@endpush
