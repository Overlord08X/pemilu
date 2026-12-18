@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Profil Saya</h1>
        <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
            Kelola informasi akun dan perbarui kata sandi Anda secara berkala.
        </p>
    </div>

    <div class="grid max-w-4xl gap-5 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="card space-y-4 p-5">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between gap-2 border-b border-[#c8964e]/35 pb-3 dark:border-[#d7a764]/20">
                <div>
                    <h2 class="text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Informasi Akun</h2>
                    <p class="text-xs text-[#6e4e35] dark:text-[#bfa177]">Dipakai untuk masuk ke panel pengelola.</p>
                </div>
                <span class="badge bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45 dark:bg-[#d7a764]/20 dark:text-[#fae2a8]">
                    {{ $user->isSuperadmin() ? 'Superadmin' : 'Admin' }}
                </span>
            </div>

            <div>
                <label for="name" class="label">Nama</label>
                <input id="name" name="name" required maxlength="120"
                       value="{{ old('name', $user->name) }}" class="input">
            </div>

            <div>
                <label for="email" class="label">Email</label>
                <input id="email" type="email" name="email" required maxlength="190"
                       value="{{ old('email', $user->email) }}" class="input">
            </div>

            <div class="border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
                <button type="submit" class="btn-primary">Simpan Profil</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.profile.password') }}" class="card space-y-4 p-5">
            @csrf
            @method('PUT')

            <div class="border-b border-[#c8964e]/35 pb-3 dark:border-[#d7a764]/20">
                <h2 class="text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Ubah Kata Sandi</h2>
                <p class="text-xs text-[#6e4e35] dark:text-[#bfa177]">Gunakan minimal 8 karakter yang sulit ditebak.</p>
            </div>

            <div>
                <label for="current_password" class="label">Kata Sandi Saat Ini</label>
                <div class="relative">
                    <input id="current_password" type="password" name="current_password" required
                           autocomplete="current-password" class="input pr-20">
                    <button type="button" data-toggle-pw="current_password" aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto flex h-9 items-center rounded-lg px-3 text-xs font-semibold text-[#6e4e35] transition hover:bg-[#faf1e1] hover:text-[#2b1608] dark:text-[#d7a764] dark:hover:bg-[#2a1508]">
                        Lihat
                    </button>
                </div>
            </div>

            <div>
                <label for="password" class="label">
                    Kata Sandi Baru <span class="font-normal text-[#8c5a26]/80 dark:text-[#bfa177]">(min. 8 karakter)</span>
                </label>
                <div class="relative">
                    <input id="password" type="password" name="password" required minlength="8"
                           autocomplete="new-password" class="input pr-20">
                    <button type="button" data-toggle-pw="password" aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto flex h-9 items-center rounded-lg px-3 text-xs font-semibold text-[#6e4e35] transition hover:bg-[#faf1e1] hover:text-[#2b1608] dark:text-[#d7a764] dark:hover:bg-[#2a1508]">
                        Lihat
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="label">Konfirmasi Kata Sandi Baru</label>
                <div class="relative">
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                           autocomplete="new-password" class="input pr-20">
                    <button type="button" data-toggle-pw="password_confirmation" aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto flex h-9 items-center rounded-lg px-3 text-xs font-semibold text-[#6e4e35] transition hover:bg-[#faf1e1] hover:text-[#2b1608] dark:text-[#d7a764] dark:hover:bg-[#2a1508]">
                        Lihat
                    </button>
                </div>
            </div>

            <div class="border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
                <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
            const target = document.getElementById(btn.dataset.togglePw);
            if (!target) return;

            btn.addEventListener('click', () => {
                const show = target.type === 'password';
                target.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyi' : 'Lihat';
                btn.setAttribute('aria-pressed', String(show));
            });
        });
    </script>
@endpush
