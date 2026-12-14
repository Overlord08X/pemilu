@extends('layouts.app')

@section('title', 'Tampilan Situs')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Tampilan Situs</h1>
        <p class="text-sm text-slate-500">
            Atur nama situs, subjudul, catatan bantuan pemilih, dan logo yang tampil di halaman depan serta seluruh panel.
        </p>
    </div>

    <div class="grid gap-5 lg:grid-cols-12">
        <form method="POST" action="{{ route('admin.site.update') }}" enctype="multipart/form-data"
              class="card space-y-4 p-5 lg:col-span-7">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-base font-bold text-slate-900">Identitas &amp; Teks Halaman Masuk</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Perubahan langsung berlaku di halaman pemilih (<span class="font-mono">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: request()->getHost() }}</span>), tab browser, dan bilik suara.
                </p>
            </div>

            <div>
                <label for="site_name" class="label">Nama Situs / Judul Utama</label>
                <input id="site_name" name="site_name" required maxlength="120"
                       value="{{ old('site_name', $site->site_name) }}"
                       class="input" placeholder="E-Voting PPI Sakarya">
                <p class="hint">Ditampilkan sebagai judul utama di halaman masuk pemilih, header bilik suara, dan sidebar pengelola.</p>
            </div>

            <div>
                <label for="voter_login_subtitle" class="label">Subjudul Halaman Pemilih</label>
                <input id="voter_login_subtitle" name="voter_login_subtitle" required maxlength="255"
                       value="{{ old('voter_login_subtitle', $site->voter_login_subtitle) }}"
                       class="input" placeholder="Masukkan token pemilih yang diberikan panitia.">
                <p class="hint">Kalimat singkat tepat di bawah judul utama pada halaman masuk token.</p>
            </div>

            <div>
                <label for="voter_login_note" class="label">Catatan Bantuan Pemilih</label>
                <textarea id="voter_login_note" name="voter_login_note" rows="3" required maxlength="1000"
                          class="input">{{ old('voter_login_note', $site->voter_login_note) }}</textarea>
                <p class="hint">Ditampilkan di bawah tombol Masuk, misalnya informasi kontak panitia jika token hilang.</p>
            </div>

            <div>
                <label for="logo" class="label">
                    Logo Situs <span class="font-normal text-slate-400">(JPG, PNG, WEBP &mdash; maks. 2 MB)</span>
                </label>
                <div class="flex flex-wrap items-center gap-4">
                    <img id="current-logo-thumb" src="{{ $site->logoUrl() }}" alt="Logo {{ $site->site_name }}"
                         class="h-16 w-16 shrink-0 rounded-full bg-white object-contain p-1 shadow-sm ring-1 ring-slate-200">
                    <div class="min-w-0 flex-1 space-y-2">
                        <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                               class="input file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                        @if ($site->hasCustomLogo())
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                                <input id="remove_logo" type="checkbox" name="remove_logo" value="1"
                                       @checked(old('remove_logo'))
                                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                Kembalikan ke logo bawaan
                            </label>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                <button type="submit" class="btn-primary">Simpan Tampilan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Kembali ke Dasbor</a>
            </div>
        </form>

        <div class="card flex flex-col justify-between p-5 lg:col-span-5">
            <div>
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900">Pratinjau Halaman Pemilih</h2>
                    <span class="badge bg-indigo-50 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">Langsung</span>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-100 p-5 dark:border-slate-800 dark:bg-slate-950">
                    <div class="mb-4 text-center">
                        <img id="preview-logo"
                             src="{{ $site->logoUrl() }}"
                             data-default-src="{{ \Illuminate\Support\Facades\Vite::asset('resources/assets/logo-kpu.png') }}"
                             data-current-src="{{ $site->logoUrl() }}"
                             alt="Pratinjau logo"
                             class="mx-auto mb-3 h-14 w-14 rounded-full bg-white object-contain shadow ring-1 ring-slate-900/10">
                        <p id="preview-site-name" class="text-base font-bold text-slate-900 dark:text-white">{{ old('site_name', $site->site_name) }}</p>
                        <p id="preview-subtitle" class="mx-auto mt-1 max-w-xs text-xs text-slate-500 dark:text-indigo-200">{{ old('voter_login_subtitle', $site->voter_login_subtitle) }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-900/5">
                        <div class="mb-3 rounded-xl border border-indigo-100 bg-indigo-50/70 px-3 py-2 text-center">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-indigo-500">Pemilihan</p>
                            <p class="mt-0.5 text-xs font-bold text-indigo-800">{{ $election->election_title }}</p>
                        </div>

                        <p class="text-xs font-bold text-slate-900">Token Pemilih</p>
                        <div class="mt-1.5 rounded-xl border border-slate-300 bg-slate-50 py-2 text-center font-mono text-sm font-bold tracking-[0.35em] text-slate-400">
                            XXXXXXXX
                        </div>
                        <div class="mt-3 rounded-xl bg-indigo-600 py-2 text-center text-xs font-semibold text-white">
                            Masuk &amp; Mulai Memilih
                        </div>
                        <p id="preview-note" class="mt-3 whitespace-pre-line text-center text-[11px] leading-relaxed text-slate-500">{{ old('voter_login_note', $site->voter_login_note) }}</p>
                    </div>

                    <p class="mt-3 text-center text-[11px] text-slate-400">
                        &copy; {{ now()->year }} <span id="preview-footer-name">{{ old('site_name', $site->site_name) }}</span>
                    </p>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-500">
                Judul pemilihan (<span class="font-medium text-slate-700">{{ $election->election_title }}</span>) dan jadwal tetap diatur melalui menu
                @if (auth()->user()->isSuperadmin())
                    <a href="{{ route('superadmin.settings.edit') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">Pengaturan Pemilihan</a>.
                @else
                    <span class="font-medium text-slate-700">Pengaturan Pemilihan</span> oleh Superadmin.
                @endif
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const siteNameInput = document.getElementById('site_name');
        const subtitleInput = document.getElementById('voter_login_subtitle');
        const noteInput = document.getElementById('voter_login_note');
        const logoInput = document.getElementById('logo');
        const removeLogoCheckbox = document.getElementById('remove_logo');

        const previewSiteName = document.getElementById('preview-site-name');
        const previewFooterName = document.getElementById('preview-footer-name');
        const previewSubtitle = document.getElementById('preview-subtitle');
        const previewNote = document.getElementById('preview-note');
        const previewLogo = document.getElementById('preview-logo');
        const thumbLogo = document.getElementById('current-logo-thumb');

        let activeBlobUrl = null;

        siteNameInput?.addEventListener('input', () => {
            const val = siteNameInput.value.trim() || @json(\App\Models\SiteSetting::DEFAULT_SITE_NAME);
            previewSiteName.textContent = val;
            previewFooterName.textContent = val;
        });

        subtitleInput?.addEventListener('input', () => {
            previewSubtitle.textContent = subtitleInput.value.trim() || @json(\App\Models\SiteSetting::DEFAULT_VOTER_LOGIN_SUBTITLE);
        });

        noteInput?.addEventListener('input', () => {
            previewNote.textContent = noteInput.value.trim() || @json(\App\Models\SiteSetting::DEFAULT_VOTER_LOGIN_NOTE);
        });

        const setLogoSrc = (src) => {
            previewLogo.src = src;
            thumbLogo.src = src;
        };

        logoInput?.addEventListener('change', () => {
            if (activeBlobUrl) {
                URL.revokeObjectURL(activeBlobUrl);
                activeBlobUrl = null;
            }
            const file = logoInput.files?.[0];
            if (file) {
                activeBlobUrl = URL.createObjectURL(file);
                setLogoSrc(activeBlobUrl);
                if (removeLogoCheckbox) removeLogoCheckbox.checked = false;
            } else {
                setLogoSrc(removeLogoCheckbox?.checked ? previewLogo.dataset.defaultSrc : previewLogo.dataset.currentSrc);
            }
        });

        removeLogoCheckbox?.addEventListener('change', () => {
            if (removeLogoCheckbox.checked) {
                if (logoInput) logoInput.value = '';
                if (activeBlobUrl) {
                    URL.revokeObjectURL(activeBlobUrl);
                    activeBlobUrl = null;
                }
                setLogoSrc(previewLogo.dataset.defaultSrc);
            } else {
                setLogoSrc(previewLogo.dataset.currentSrc);
            }
        });
    </script>
@endpush
