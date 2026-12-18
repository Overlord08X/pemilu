@extends('layouts.app')

@section('title', 'Tampilan Situs')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Tampilan Situs</h1>
        <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
            Atur nama situs, subjudul, catatan bantuan pemilih, dan logo yang tampil di halaman depan serta seluruh panel.
        </p>
    </div>

    <div class="grid gap-5 lg:grid-cols-12">
        <form method="POST" action="{{ route('admin.site.update') }}" enctype="multipart/form-data"
              class="card space-y-4 p-5 lg:col-span-7">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Identitas &amp; Teks Halaman Masuk</h2>
                <p class="mt-0.5 text-xs text-[#6e4e35] dark:text-[#bfa177]">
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
                    Logo Situs <span class="font-normal text-[#8c5a26]/80 dark:text-[#bfa177]">(JPG, PNG, WEBP &mdash; maks. 2 MB)</span>
                </label>
                <div class="flex flex-wrap items-center gap-4">
                    <img id="current-logo-thumb" src="{{ $site->logoUrl() }}" alt="Logo {{ $site->site_name }}"
                         class="h-16 w-16 shrink-0 rounded-full bg-white object-contain p-1 shadow-sm ring-2 ring-[#c8964e]/60">
                    <div class="min-w-0 flex-1 space-y-2">
                        <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                               class="input file:mr-3 file:rounded-lg file:border-0 file:bg-[#faf1e1] file:px-3 file:py-2 file:text-sm file:font-semibold file:text-[#8c5a26] hover:file:bg-[#f2e2c4] dark:file:bg-[#2a1508] dark:file:text-[#f4c586]">
                        @if ($site->hasCustomLogo())
                            <label class="inline-flex items-center gap-2 text-xs text-[#6e4e35] dark:text-[#dfcaa6]">
                                <input id="remove_logo" type="checkbox" name="remove_logo" value="1"
                                       @checked(old('remove_logo'))
                                       class="rounded border-[#c8964e]/65 text-[#9a5b13] accent-[#9a5b13] focus:ring-[#c8964e]">
                                Kembalikan ke logo bawaan
                            </label>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
                <button type="submit" class="btn-primary">Simpan Tampilan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Kembali ke Dasbor</a>
            </div>
        </form>

        <div class="card flex flex-col justify-between p-5 lg:col-span-5">
            <div>
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Pratinjau Halaman Pemilih</h2>
                    <span class="badge bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45 dark:bg-[#d7a764]/20 dark:text-[#fae2a8]">Langsung</span>
                </div>

                <div class="batik-canvas overflow-hidden rounded-2xl border-2 border-[#381c0a] shadow-md dark:border-[#d7a764]/35">
                    <div class="batik-espresso-top flex items-center justify-center border-b-2 border-[#d7a764] px-2 py-1.5">
                        <span class="batik-tagline text-[8px] uppercase tracking-[0.14em]">Integritas Suara Penentu &middot; Masa Depan Bersama</span>
                    </div>
                    <div class="p-4">
                        <div class="mb-3.5 text-center">
                            <img id="preview-logo"
                                 src="{{ $site->logoUrl() }}"
                                 data-default-src="{{ \Illuminate\Support\Facades\Vite::asset('resources/assets/logo-kpu.png') }}"
                                 data-current-src="{{ $site->logoUrl() }}"
                                 alt="Pratinjau logo"
                                 class="mx-auto mb-2.5 h-14 w-14 rounded-full bg-white object-contain p-0.5 shadow ring-2 ring-[#c8964e]/75">
                            <p id="preview-site-name" class="text-base font-extrabold text-[#2b1608] dark:text-[#fae2a8]">{{ old('site_name', $site->site_name) }}</p>
                            <p id="preview-subtitle" class="mx-auto mt-1 max-w-xs text-xs text-[#6e4e35] dark:text-[#d9bd93]">{{ old('voter_login_subtitle', $site->voter_login_subtitle) }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#c8964e]/50 bg-[#fffdf9]/95 p-4 shadow-sm dark:border-[#d7a764]/30 dark:bg-[#1f1007]">
                            <div class="mb-3 rounded-xl border border-[#c8964e]/45 bg-[#faf1e1] px-3 py-2 text-center dark:border-[#d7a764]/25 dark:bg-[#2a1508]">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-[#8c5a26] dark:text-[#d7a764]">Pemilihan</p>
                                <p class="mt-0.5 text-xs font-bold text-[#2b1608] dark:text-[#fae2a8]">{{ $election->election_title }}</p>
                            </div>

                            <p class="text-xs font-bold text-[#2b1608] dark:text-[#fae2a8]">Token Pemilih</p>
                            <div class="mt-1.5 rounded-xl border border-[#c8964e]/55 bg-[#fdfaf4] py-2 text-center font-mono text-sm font-bold tracking-[0.35em] text-[#bfa382] dark:border-[#d7a764]/30 dark:bg-[#221107]">
                                XXXXXXXX
                            </div>
                            <div class="mt-3 rounded-xl py-2 text-center text-xs font-semibold text-white" style="background: linear-gradient(135deg, #6e3d16 0%, #9a5b13 60%, #b97a26 100%);">
                                Masuk &amp; Mulai Memilih
                            </div>
                            <p id="preview-note" class="mt-3 whitespace-pre-line text-center text-[11px] leading-relaxed text-[#6e4e35] dark:text-[#c7a87d]">{{ old('voter_login_note', $site->voter_login_note) }}</p>
                        </div>

                        <p class="mt-3 text-center text-[11px] text-[#7b5839] dark:text-[#bfa177]">
                            &copy; {{ now()->year }} <span id="preview-footer-name">{{ old('site_name', $site->site_name) }}</span>
                        </p>
                    </div>
                    <div class="batik-espresso-bottom h-3 border-t-2 border-[#d7a764]"></div>
                </div>
            </div>

            <p class="mt-3 text-xs text-[#6e4e35] dark:text-[#bfa177]">
                Judul pemilihan (<span class="font-medium text-[#2b1608] dark:text-[#faeed7]">{{ $election->election_title }}</span>) dan jadwal tetap diatur melalui menu
                @if (auth()->user()->isSuperadmin())
                    <a href="{{ route('superadmin.settings.edit') }}" class="font-semibold text-[#8c5a26] underline decoration-[#c8964e]/60 underline-offset-4 hover:text-[#4a2810] dark:text-[#f4c586]">Pengaturan Pemilihan</a>.
                @else
                    <span class="font-medium text-[#2b1608] dark:text-[#faeed7]">Pengaturan Pemilihan</span> oleh Superadmin.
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
