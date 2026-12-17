@extends('layouts.app')

@section('title', 'Pengaturan Pemilihan')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Pengaturan Pemilihan</h1>
        <p class="text-sm text-slate-500">
            Setiap pemilihan punya kandidat, suara, dan status partisipasi sendiri. Hanya satu pemilihan yang aktif pada satu waktu.
        </p>
        <p class="mt-1.5 text-xs text-slate-500">
            Ingin mengubah nama situs, subjudul halaman token, catatan bantuan pemilih, atau logo?
            <a href="{{ route('admin.site.edit') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                Buka Tampilan Situs &rarr;
            </a>
        </p>
    </div>

    <form method="POST" action="{{ route('superadmin.settings.update') }}" class="card max-w-2xl space-y-4 p-5">
        @csrf
        @method('PUT')

        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-slate-900">Pemilihan Saat Ini</h2>
            <span class="badge {{ $settings->state() === 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $settings->stateLabel() }}
            </span>
        </div>

        <div>
            <label for="election_title" class="label">Judul Pemilihan</label>
            <input id="election_title" name="election_title" required maxlength="190"
                   value="{{ old('election_title', $settings->election_title) }}" class="input">
        </div>

        <div>
            <label for="description" class="label">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
            <textarea id="description" name="description" rows="3" maxlength="2000" class="input">{{ old('description', $settings->description) }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2" data-tz-group>
            <div class="sm:col-span-2">
                <label for="input_timezone" class="label">Zona Waktu Input</label>
                <select id="input_timezone" name="input_timezone" class="input" data-tz-select>
                    <option value="{{ \App\Support\DualTime::TZ_TURKEY }}" @selected(old('input_timezone', \App\Support\DualTime::TZ_TURKEY) === \App\Support\DualTime::TZ_TURKEY)>
                        Waktu Turki (TRT, UTC+3)
                    </option>
                    <option value="{{ \App\Support\DualTime::TZ_INDONESIA }}" @selected(old('input_timezone') === \App\Support\DualTime::TZ_INDONESIA)>
                        Waktu Indonesia Barat (WIB, UTC+7)
                    </option>
                </select>
            </div>
            <div>
                <label for="start_time" class="label">Waktu Mulai (<span data-tz-abbr>TRT</span>)</label>
                <input id="start_time" type="datetime-local" name="start_time" required data-tz-start
                       value="{{ old('start_time', $settings->start_time->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <div>
                <label for="end_time" class="label">Waktu Selesai (<span data-tz-abbr>TRT</span>)</label>
                <input id="end_time" type="datetime-local" name="end_time" required data-tz-end
                       value="{{ old('end_time', $settings->end_time->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <p class="hint sm:col-span-2 !mt-0" data-tz-preview>
                {{ \App\Support\DualTime::range($settings->start_time, $settings->end_time) }}
            </p>
        </div>

        <div class="space-y-3 rounded-lg bg-slate-50 p-4">
            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $settings->is_active))
                       class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <span>
                    <span class="font-semibold text-slate-800">Aktifkan pemungutan suara</span>
                    <span class="block text-xs text-slate-500">Menonaktifkan pemilihan lain. Matikan untuk menutup bilik suara secara darurat.</span>
                </span>
            </label>

            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="show_live_results" value="1" @checked(old('show_live_results', $settings->show_live_results))
                       class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <span>
                    <span class="font-semibold text-slate-800">Tampilkan hasil &amp; persentase real-time ke pemilih dan publik (/dashboard)</span>
                    <span class="block text-xs text-slate-500">Pemilih dan publik dapat memantau jumlah suara &amp; persentase langsung.</span>
                </span>
            </label>

            @if ($settings->ended_early_at !== null)
                <label class="flex items-start gap-3 text-sm">
                    <input type="checkbox" name="reopen_election" value="1" @checked(old('reopen_election'))
                           class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>
                        <span class="font-semibold text-slate-800">Buka kembali pemungutan suara</span>
                        <span class="block text-xs text-slate-500">
                            Hapus penanda selesai lebih awal ({{ \App\Support\DualTime::format($settings->ended_early_at) }}) jika ingin melanjutkan pemungutan suara.
                        </span>
                    </span>
                </label>
            @endif
        </div>

        <div class="border-t border-slate-100 pt-4">
            <button type="submit" class="btn-primary">Simpan Pengaturan</button>
        </div>
    </form>

    <form method="POST" action="{{ route('superadmin.elections.store') }}" class="card mt-5 max-w-2xl space-y-4 p-5">
        @csrf

        <div>
            <h2 class="text-base font-bold text-slate-900">Buat Pemilihan Baru</h2>
            <p class="mt-1 text-sm text-slate-600">
                Untuk pemilihan berikutnya (mis. Sekretaris). Pemilihan baru dibuat tidak aktif;
                tambahkan kandidat, lalu aktifkan dari daftar di bawah.
            </p>
        </div>

        <div>
            <label for="new_title" class="label">Judul Pemilihan</label>
            <input id="new_title" name="election_title" required maxlength="190"
                   value="{{ old('election_title') }}" class="input" placeholder="Pemilihan Sekretaris">
        </div>

        <div>
            <label for="new_description" class="label">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
            <textarea id="new_description" name="description" rows="2" maxlength="2000" class="input">{{ old('description') }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2" data-tz-group>
            <div class="sm:col-span-2">
                <label for="new_input_timezone" class="label">Zona Waktu Input</label>
                <select id="new_input_timezone" name="input_timezone" class="input" data-tz-select>
                    <option value="{{ \App\Support\DualTime::TZ_TURKEY }}" @selected(old('input_timezone', \App\Support\DualTime::TZ_TURKEY) === \App\Support\DualTime::TZ_TURKEY)>
                        Waktu Turki (TRT, UTC+3)
                    </option>
                    <option value="{{ \App\Support\DualTime::TZ_INDONESIA }}" @selected(old('input_timezone') === \App\Support\DualTime::TZ_INDONESIA)>
                        Waktu Indonesia Barat (WIB, UTC+7)
                    </option>
                </select>
            </div>
            <div>
                <label for="new_start_time" class="label">Waktu Mulai (<span data-tz-abbr>TRT</span>)</label>
                <input id="new_start_time" type="datetime-local" name="start_time" required data-tz-start
                       value="{{ old('start_time', now()->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <div>
                <label for="new_end_time" class="label">Waktu Selesai (<span data-tz-abbr>TRT</span>)</label>
                <input id="new_end_time" type="datetime-local" name="end_time" required data-tz-end
                       value="{{ old('end_time', now()->addDay()->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <p class="hint sm:col-span-2 !mt-0" data-tz-preview></p>
        </div>

        <div class="border-t border-slate-100 pt-4">
            <button type="submit" class="btn-secondary">Buat Pemilihan</button>
        </div>
    </form>

    <div class="card mt-5 max-w-4xl overflow-hidden">
        <div class="border-b border-slate-100 p-5">
            <h2 class="text-base font-bold text-slate-900">Daftar Pemilihan</h2>
            <p class="mt-1 text-sm text-slate-600">Arsip hasil tetap tersimpan. Kelola status aktif, hentikan sementara, atau akhiri pemilihan dari daftar ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="table-th">Pemilihan</th>
                        <th scope="col" class="table-th">Status</th>
                        <th scope="col" class="table-th">Kandidat</th>
                        <th scope="col" class="table-th">Suara</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($elections as $election)
                        <tr>
                            <td class="table-td">
                                <p class="font-semibold text-slate-900">{{ $election->election_title }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ \App\Support\DualTime::range($election->start_time, $election->end_time, 'd M Y') }}
                                </p>
                            </td>
                            <td class="table-td">
                                <span class="badge {{ $election->state() === 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $election->stateLabel() }}
                                </span>
                            </td>
                            <td class="table-td tabular-nums">{{ $election->candidates_count }}</td>
                            <td class="table-td tabular-nums">{{ $election->votes_count }}</td>
                            <td class="table-td">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.candidates.index', ['election_id' => $election->id]) }}"
                                       class="btn-secondary btn-sm">Kandidat</a>
                                    @if ($election->is_active)
                                        <span class="badge bg-indigo-100 text-indigo-700">Aktif</span>
                                        @if ($election->state() !== 'ended')
                                            <form method="POST" action="{{ route('superadmin.elections.end', $election) }}"
                                                  data-confirm="Akhiri pemilihan {{ $election->election_title }} sekarang? Status akan langsung menjadi Selesai sehingga pemilih tidak bisa lagi memilih dan konfirmasi persentase hasil di Dasbor langsung dibuka.">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-danger btn-sm">Akhiri Sekarang</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('superadmin.elections.deactivate', $election) }}"
                                              data-confirm="Nonaktifkan pemilihan {{ $election->election_title }}? Bilik suara akan ditutup sementara (status menjadi Ditutup dan dapat diaktifkan kembali nanti).">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-secondary btn-sm">Nonaktifkan</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('superadmin.elections.activate', $election) }}"
                                              data-confirm="Aktifkan pemilihan {{ $election->election_title }}? Pemilihan lain akan dinonaktifkan.">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-secondary btn-sm" @disabled($election->candidates_count === 0)>
                                                Aktifkan
                                            </button>
                                        </form>
                                        @if ($election->votes_count === 0)
                                            <form method="POST" action="{{ route('superadmin.elections.destroy', $election) }}"
                                                  data-confirm="Hapus pemilihan {{ $election->election_title }} beserta kandidatnya?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mt-5 max-w-2xl border-rose-200 p-5">
        <h2 class="text-base font-bold text-rose-700">Atur Ulang Data Pemilihan Ini</h2>
        <p class="mt-1 text-sm text-slate-600">
            Tindakan ini menghapus <span class="font-semibold">seluruh suara pada pemilihan
            &ldquo;{{ $settings->election_title }}&rdquo;</span> dan mereset status pemilihnya menjadi belum memilih.
            Pemilihan lain, kandidat, dan akun tidak tersentuh. Tindakan tidak dapat dibatalkan.
        </p>

        <form method="POST" action="{{ route('superadmin.reset') }}" class="mt-4 space-y-3"
              data-confirm="Hapus seluruh suara pemilihan ini dan reset status pemilih? Tindakan ini tidak dapat dibatalkan.">
            @csrf
            <div class="max-w-xs">
                <label for="password" class="label">Konfirmasi Kata Sandi Anda</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="input">
            </div>
            <button type="submit" class="btn-danger">Atur Ulang Data Pemilihan</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        const TZ_INFO = {
            'Europe/Istanbul': { offsetMin: 180, abbr: 'TRT' },
            'Asia/Jakarta': { offsetMin: 420, abbr: 'WIB' },
        };

        const toUtcMs = (value, tz) => {
            if (!value || !TZ_INFO[tz]) return null;
            const [datePart, timePart] = value.split('T');
            if (!datePart || !timePart) return null;
            const [y, m, d] = datePart.split('-').map(Number);
            const [hh, mm] = timePart.split(':').map(Number);
            if ([y, m, d, hh, mm].some(Number.isNaN)) return null;
            return Date.UTC(y, m - 1, d, hh, mm) - TZ_INFO[tz].offsetMin * 60000;
        };

        const toLocalInputValue = (utcMs, tz) => {
            const shifted = new Date(utcMs + TZ_INFO[tz].offsetMin * 60000);
            const pad = (n) => String(n).padStart(2, '0');
            return `${shifted.getUTCFullYear()}-${pad(shifted.getUTCMonth() + 1)}-${pad(shifted.getUTCDate())}T${pad(shifted.getUTCHours())}:${pad(shifted.getUTCMinutes())}`;
        };

        const fmtHuman = (utcMs, tz) => {
            const shifted = new Date(utcMs + TZ_INFO[tz].offsetMin * 60000);
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'UTC',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
            }).format(shifted).replace(/\./g, ':') + ` ${TZ_INFO[tz].abbr}`;
        };

        document.querySelectorAll('[data-tz-group]').forEach((group) => {
            const select = group.querySelector('[data-tz-select]');
            const startInput = group.querySelector('[data-tz-start]');
            const endInput = group.querySelector('[data-tz-end]');
            const preview = group.querySelector('[data-tz-preview]');
            const abbrEls = group.querySelectorAll('[data-tz-abbr]');
            let currentTz = select.value;

            const renderPreview = () => {
                const info = TZ_INFO[currentTz] || TZ_INFO['Europe/Istanbul'];
                abbrEls.forEach((el) => { el.textContent = info.abbr; });

                const startMs = toUtcMs(startInput.value, currentTz);
                const endMs = toUtcMs(endInput.value, currentTz);
                if (startMs === null || endMs === null) {
                    preview.textContent = '';
                    return;
                }

                preview.textContent =
                    `Turki: ${fmtHuman(startMs, 'Europe/Istanbul')} – ${fmtHuman(endMs, 'Europe/Istanbul')} · ` +
                    `Indonesia: ${fmtHuman(startMs, 'Asia/Jakarta')} – ${fmtHuman(endMs, 'Asia/Jakarta')}`;
            };

            select.addEventListener('change', () => {
                const nextTz = select.value;
                const startMs = toUtcMs(startInput.value, currentTz);
                const endMs = toUtcMs(endInput.value, currentTz);

                if (startMs !== null) startInput.value = toLocalInputValue(startMs, nextTz);
                if (endMs !== null) endInput.value = toLocalInputValue(endMs, nextTz);

                currentTz = nextTz;
                renderPreview();
            });

            startInput.addEventListener('input', renderPreview);
            endInput.addEventListener('input', renderPreview);
            renderPreview();
        });
    </script>
@endpush
