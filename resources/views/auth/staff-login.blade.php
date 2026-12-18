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
                        class="absolute inset-y-0 right-1 my-auto flex h-9 items-center rounded-lg px-3 text-xs font-semibold text-[#6e4e35] transition hover:bg-[#faf1e1] hover:text-[#2b1608] dark:text-[#d7a764] dark:hover:bg-[#2a1508] dark:hover:text-[#fae2a8]">
                    Lihat
                </button>
            </div>
        </div>

        <label class="flex items-center gap-2.5 text-sm text-[#5c3d22] dark:text-[#dfcaa6]">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#c8964e]/70 text-[#9a5b13] accent-[#9a5b13]">
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <div class="mt-6 border-t border-[#c8964e]/35 pt-4 text-center dark:border-[#d7a764]/20">
        <a href="{{ route('home') }}" class="text-xs font-semibold text-[#8c5a26] underline decoration-[#c8964e]/60 underline-offset-4 transition hover:text-[#2b1608] dark:text-[#d7a764] dark:hover:text-[#fae2a8]">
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
