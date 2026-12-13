@extends('layouts.app')

@section('title', 'Pengaturan Pemilihan')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Pengaturan Pemilihan</h1>
        <p class="text-sm text-slate-500">
            Setiap pemilihan punya kandidat, suara, dan status partisipasi sendiri. Hanya satu pemilihan yang aktif pada satu waktu.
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

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="start_time" class="label">Waktu Mulai (Turki / TRT)</label>
                <input id="start_time" type="datetime-local" name="start_time" required
                       value="{{ old('start_time', $settings->start_time->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <div>
                <label for="end_time" class="label">Waktu Selesai (Turki / TRT)</label>
                <input id="end_time" type="datetime-local" name="end_time" required
                       value="{{ old('end_time', $settings->end_time->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <p class="hint sm:col-span-2 !mt-0">
                Jadwal saat ini: <span class="font-semibold text-slate-700">{{ \App\Support\DualTime::range($settings->start_time, $settings->end_time) }}</span>.
                Input memakai Waktu Turki (TRT); Indonesia Barat (WIB) lebih cepat 4 jam.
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
                    <span class="font-semibold text-slate-800">Tampilkan hasil sementara ke pemilih</span>
                    <span class="block text-xs text-slate-500">Pemilih yang sudah memilih selalu dapat melihat hasil.</span>
                </span>
            </label>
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

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="new_start_time" class="label">Waktu Mulai (Turki / TRT)</label>
                <input id="new_start_time" type="datetime-local" name="start_time" required
                       value="{{ old('start_time', now()->format('Y-m-d\TH:i')) }}" class="input">
            </div>
            <div>
                <label for="new_end_time" class="label">Waktu Selesai (Turki / TRT)</label>
                <input id="new_end_time" type="datetime-local" name="end_time" required
                       value="{{ old('end_time', now()->addDay()->format('Y-m-d\TH:i')) }}" class="input">
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4">
            <button type="submit" class="btn-secondary">Buat Pemilihan</button>
        </div>
    </form>

    <div class="card mt-5 max-w-2xl overflow-hidden">
        <div class="border-b border-slate-100 p-5">
            <h2 class="text-base font-bold text-slate-900">Daftar Pemilihan</h2>
            <p class="mt-1 text-sm text-slate-600">Arsip hasil tetap tersimpan. Aktifkan satu pemilihan untuk membuka bilik suara.</p>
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
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.candidates.index', ['election_id' => $election->id]) }}"
                                       class="btn-secondary btn-sm">Kandidat</a>
                                    @if ($election->is_active)
                                        <span class="badge bg-indigo-100 text-indigo-700">Aktif</span>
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
