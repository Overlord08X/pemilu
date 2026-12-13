@extends('layouts.app')

@section('title', 'Pemilih')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen Pemilih</h1>
            <p class="text-sm text-slate-500">
                {{ number_format($voters->total(), 0, ',', '.') }} ditampilkan dari {{ number_format($stats['total'], 0, ',', '.') }} pemilih
                ({{ number_format($stats['with_email'], 0, ',', '.') }} punya email,
                {{ number_format($stats['without_email'], 0, ',', '.') }} belum punya email).
                Status mengacu pada <span class="font-semibold text-slate-700">{{ $election->election_title }}</span>.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.voters.create') }}" class="btn-primary">Tambah Pemilih</a>
            <a href="{{ route('admin.voters.import') }}" class="btn-secondary">Impor CSV</a>
            <a href="{{ route('admin.voters.export') }}" class="btn-secondary">Ekspor CSV</a>
            <form method="POST" action="{{ route('admin.voters.send-all-tokens') }}"
                  data-confirm="Kirim email token ke semua {{ number_format($stats['with_email'], 0, ',', '.') }} pemilih yang memiliki email? Pengiriman diproses melalui antrean.">
                @csrf
                <button type="submit" class="btn-secondary" @disabled($stats['with_email'] === 0)>
                    Kirim Semua Token
                </button>
            </form>
        </div>
    </div>

    <form id="filter-form" method="GET" action="{{ route('admin.voters.index') }}" class="card mb-4 grid gap-3 p-4 sm:grid-cols-12 sm:items-end">
        <div class="sm:col-span-4">
            <label for="search" class="label">Cari</label>
            <input id="search" name="search" value="{{ $search }}" class="input"
                   placeholder="Nama atau Email">
        </div>
        <div class="sm:col-span-3">
            <label for="email_status" class="label">Email</label>
            <select id="email_status" name="email_status" class="input" onchange="this.form.requestSubmit()">
                <option value="" @selected($emailStatus === '')>Semua</option>
                <option value="ada" @selected($emailStatus === 'ada')>Sudah Ada Email</option>
                <option value="belum" @selected($emailStatus === 'belum')>Belum Ada Email</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="status" class="label">Status Pilih</label>
            <select id="status" name="status" class="input" onchange="this.form.requestSubmit()">
                <option value="" @selected($status === '')>Semua</option>
                <option value="sudah" @selected($status === 'sudah')>Sudah Memilih</option>
                <option value="belum" @selected($status === 'belum')>Belum Memilih</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label for="per_page" class="label">Tampilkan</label>
            <select id="per_page" name="per_page" class="input" onchange="this.form.requestSubmit()">
                @foreach (['5' => '5 baris', '10' => '10 baris', '25' => '25 baris', '50' => '50 baris', '100' => '100 baris', 'all' => 'Semua (All)'] as $value => $label)
                    <option value="{{ $value }}" @selected($perPage === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex flex-wrap gap-2 sm:col-span-12">
            <button type="submit" class="btn-primary btn-sm">Terapkan</button>
            <a href="{{ route('admin.voters.index') }}" class="btn-secondary btn-sm">Atur Ulang</a>
        </div>
    </form>

    <form id="bulk-send-form" method="POST" action="{{ route('admin.voters.send-selected-tokens') }}" data-confirm="Kirim email token ke pemilih yang dipilih?">
        @csrf
    </form>

    <div class="card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50 px-4 py-3">
            <p class="text-xs text-slate-600">
                <span id="selected-count" class="font-bold text-slate-900">0</span> pemilih dipilih
                <span class="hidden sm:inline">&middot; Centang 1, 2, 3, atau lebih pemilih untuk dikirim bersamaan, atau klik Kirim Token per baris.</span>
            </p>
            <button id="bulk-send-btn" type="submit" form="bulk-send-form" class="btn-primary btn-sm" disabled>
                Kirim Token Terpilih (<span id="selected-btn-count">0</span>)
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="table-th w-10">
                            <input id="select-all-voters" type="checkbox"
                                   class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                   aria-label="Pilih semua pemilih yang punya email di tampilan ini">
                        </th>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Email</th>
                        <th scope="col" class="table-th">Token</th>
                        <th scope="col" class="table-th">Status</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($voters as $voter)
                        @php
                            $hasVoted = in_array($voter->id, $votedIds, true);
                            $hasEmail = filled($voter->identifier) && filter_var($voter->identifier, FILTER_VALIDATE_EMAIL) !== false;
                        @endphp
                        <tr>
                            <td class="table-td">
                                <input type="checkbox"
                                       name="voter_ids[]"
                                       value="{{ $voter->id }}"
                                       form="bulk-send-form"
                                       data-voter-checkbox
                                       @disabled(! $hasEmail)
                                       aria-label="Pilih {{ $voter->name }}"
                                       class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-40">
                            </td>
                            <td class="table-td font-semibold text-slate-900">{{ $voter->name }}</td>
                            <td class="table-td">
                                @if ($voter->identifier)
                                    <span class="break-all">{{ $voter->identifier }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                                @if ($voter->token_sent_at)
                                    <span class="mt-0.5 block text-xs text-emerald-600 dark:text-emerald-400">
                                        Email terkirim {{ \App\Support\DualTime::format($voter->token_sent_at, 'd M H:i') }}
                                    </span>
                                @endif
                            </td>
                            <td class="table-td">
                                <code class="rounded bg-slate-100 px-2 py-1 text-xs font-bold tracking-widest text-slate-800">{{ $voter->token }}</code>
                            </td>
                            <td class="table-td">
                                @if ($hasVoted)
                                    <span class="badge bg-emerald-100 text-emerald-700">Sudah Memilih</span>
                                @else
                                    <span class="badge bg-amber-100 text-amber-700">Belum Memilih</span>
                                @endif
                            </td>
                            <td class="table-td">
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    <form method="POST" action="{{ route('admin.voters.send-token', $voter) }}"
                                          data-confirm="Kirim email token ke {{ $voter->name }} ({{ $voter->identifier }})?">
                                        @csrf
                                        <button type="submit" class="btn-primary btn-sm" @disabled(! $hasEmail)>
                                            Kirim Token
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.voters.edit', $voter) }}" class="btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.voters.reset', $voter) }}"
                                          data-confirm="Atur ulang status pemilih {{ $voter->name }}? Pemilih akan dapat memilih kembali. Catatan: suara sebelumnya tidak dapat dihapus karena bersifat anonim — gunakan fitur 'Atur Ulang Data Pemilihan' di Pengaturan jika ingin menghapus seluruh suara.">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-secondary btn-sm" @disabled(! $hasVoted)>
                                            Atur Ulang Status
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.voters.destroy', $voter) }}"
                                          data-confirm="Hapus pemilih {{ $voter->name }}? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm" @disabled($hasVoted)>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-td py-10 text-center text-slate-500">
                                Tidak ada pemilih yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $voters->links() }}</div>
@endsection

@push('scripts')
    <script>
        const selectAll = document.getElementById('select-all-voters');
        const checkboxes = Array.from(document.querySelectorAll('[data-voter-checkbox]:not(:disabled)'));
        const selectedCount = document.getElementById('selected-count');
        const selectedBtnCount = document.getElementById('selected-btn-count');
        const bulkSendBtn = document.getElementById('bulk-send-btn');
        const bulkSendForm = document.getElementById('bulk-send-form');

        const syncBulkSelection = () => {
            const checked = checkboxes.filter((box) => box.checked).length;
            selectedCount.textContent = String(checked);
            selectedBtnCount.textContent = String(checked);
            bulkSendBtn.disabled = checked === 0;
            bulkSendForm.dataset.confirm = `Kirim email token ke ${checked} pemilih terpilih?`;

            if (selectAll) {
                selectAll.disabled = checkboxes.length === 0;
                selectAll.checked = checkboxes.length > 0 && checked === checkboxes.length;
                selectAll.indeterminate = checked > 0 && checked < checkboxes.length;
            }
        };

        selectAll?.addEventListener('change', () => {
            checkboxes.forEach((box) => {
                box.checked = selectAll.checked;
            });
            syncBulkSelection();
        });

        checkboxes.forEach((box) => box.addEventListener('change', syncBulkSelection));
        syncBulkSelection();
    </script>
@endpush
