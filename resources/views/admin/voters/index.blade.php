@extends('layouts.app')

@section('title', 'Pemilih')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Manajemen Pemilih</h1>
            <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
                {{ number_format($voters->total(), 0, ',', '.') }} ditampilkan dari {{ number_format($stats['total'], 0, ',', '.') }} pemilih
                ({{ number_format($stats['with_email'], 0, ',', '.') }} punya email,
                {{ number_format($stats['without_email'], 0, ',', '.') }} belum punya email).
                Status mengacu pada <span class="font-semibold text-[#4a2810] dark:text-[#faeed7]">{{ $election->election_title }}</span>.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.voters.create') }}" class="btn-primary">Tambah Pemilih</a>
            <a href="{{ route('admin.voters.import') }}" class="btn-secondary">Impor CSV</a>
            <div class="relative" data-export-menu>
                <button id="export-menu-btn" type="button" class="btn-secondary"
                        aria-haspopup="menu" aria-expanded="false" aria-controls="export-menu-panel">
                    Ekspor Data <span aria-hidden="true">&#9662;</span>
                </button>
                <div id="export-menu-panel" role="menu" aria-labelledby="export-menu-btn"
                     class="card absolute left-0 z-20 mt-2 hidden w-72 p-1.5 shadow-lg sm:left-auto sm:right-0">
                    <a href="{{ route('admin.voters.export') }}" role="menuitem"
                       class="block rounded-xl px-3 py-2 text-left transition hover:bg-[#faf1e1] dark:hover:bg-[#2a1508]">
                        <span class="block text-sm font-semibold text-[#2b1608] dark:text-[#fae2a8]">Ekspor Biasa (.csv)</span>
                        <span class="block text-xs text-[#6e4e35] dark:text-[#bfa177]">Format CSV standar tanpa warna.</span>
                    </a>
                    <a href="{{ route('admin.voters.export-xlsx') }}" role="menuitem"
                       class="mt-1 block rounded-xl px-3 py-2 text-left transition hover:bg-[#faf1e1] dark:hover:bg-[#2a1508]">
                        <span class="block text-sm font-semibold text-[#2b1608] dark:text-[#fae2a8]">Ekspor Berwarna (.xlsx Excel)</span>
                        <span class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-[#6e4e35] dark:text-[#bfa177]">
                            <span class="inline-block rounded bg-emerald-100 px-1.5 py-0.5 font-medium text-emerald-700">Hijau: Sudah</span>
                            <span class="inline-block rounded bg-rose-100 px-1.5 py-0.5 font-medium text-rose-700">Merah: Belum</span>
                            <span>+ waktu</span>
                        </span>
                    </a>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.voters.send-all-tokens') }}"
                  data-confirm="Kirim email token ke semua {{ number_format($stats['with_email'], 0, ',', '.') }} pemilih yang memiliki email? Pengiriman diproses melalui antrean.">
                @csrf
                <button type="submit" class="btn-secondary" @disabled($stats['with_email'] === 0)>
                    Kirim Semua Token
                </button>
            </form>
            <form method="POST" action="{{ route('admin.voters.destroy-all') }}"
                  data-confirm="Hapus semua {{ number_format($stats['total'], 0, ',', '.') }} data pemilih? Pemilih yang sudah memilih akan dilewati. Tindakan ini tidak dapat dibatalkan.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger" @disabled($stats['total'] === 0)>
                    Hapus Semua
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
        <div id="bulk-send-inputs"></div>
    </form>

    <form id="bulk-delete-form" method="POST" action="{{ route('admin.voters.destroy-selected') }}" data-confirm="Hapus pemilih yang dipilih? Tindakan ini tidak dapat dibatalkan.">
        @csrf
        @method('DELETE')
        <div id="bulk-delete-inputs"></div>
    </form>

    <div class="card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#c8964e]/35 bg-[#faf1e1]/80 px-4 py-3 dark:border-[#d7a764]/20 dark:bg-[#29160a]">
            <p class="text-xs text-[#6e4e35] dark:text-[#dfcaa6]">
                <span id="selected-count" class="font-bold text-[#2b1608] dark:text-[#fae2a8]">0</span> pemilih dipilih
                <span class="hidden sm:inline">&middot; Centang baris pemilih untuk kirim token atau hapus terpilih sekaligus.</span>
            </p>
            <div class="flex flex-wrap items-center gap-2">
                <button id="bulk-send-btn" type="submit" form="bulk-send-form" class="btn-primary btn-sm" disabled>
                    Kirim Token Terpilih (<span id="selected-email-count">0</span>)
                </button>
                <button id="bulk-delete-btn" type="submit" form="bulk-delete-form" class="btn-danger btn-sm" disabled>
                    Hapus Terpilih (<span id="selected-deletable-count">0</span>)
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#c8964e]/35 dark:divide-[#d7a764]/20">
                <thead class="bg-[#faf1e1] dark:bg-[#29160a]">
                    <tr>
                        <th scope="col" class="table-th w-10">
                            <input id="select-all-voters" type="checkbox"
                                   class="h-4 w-4 rounded border-[#c8964e]/70 text-[#9a5b13] accent-[#9a5b13] focus:ring-[#c8964e]"
                                   aria-label="Pilih semua pemilih di tampilan ini">
                        </th>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Email</th>
                        <th scope="col" class="table-th">Token</th>
                        <th scope="col" class="table-th">Status</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c8964e]/20 bg-[#fffdf9] dark:divide-[#d7a764]/15 dark:bg-[#1f1007]">
                    @forelse ($voters as $voter)
                        @php
                            $hasVoted = in_array($voter->id, $votedIds, true);
                            $hasEmail = filled($voter->identifier) && filter_var($voter->identifier, FILTER_VALIDATE_EMAIL) !== false;
                        @endphp
                        <tr>
                            <td class="table-td">
                                <input type="checkbox"
                                       value="{{ $voter->id }}"
                                       data-voter-checkbox
                                       data-has-email="{{ $hasEmail ? '1' : '0' }}"
                                       data-has-voted="{{ $hasVoted ? '1' : '0' }}"
                                       aria-label="Pilih {{ $voter->name }}"
                                       class="h-4 w-4 rounded border-[#c8964e]/70 text-[#9a5b13] accent-[#9a5b13] focus:ring-[#c8964e]">
                            </td>
                            <td class="table-td font-semibold text-[#2b1608] dark:text-[#faeed7]">{{ $voter->name }}</td>
                            <td class="table-td">
                                @if ($voter->identifier)
                                    <span class="break-all">{{ $voter->identifier }}</span>
                                @else
                                    <span class="text-[#8c5a26]/65">-</span>
                                @endif
                                @if ($voter->token_sent_at)
                                    <span class="mt-0.5 block text-xs text-emerald-600 dark:text-emerald-400">
                                        Email terkirim {{ \App\Support\DualTime::format($voter->token_sent_at, 'd M H:i') }}
                                    </span>
                                @endif
                            </td>
                            <td class="table-td">
                                <code class="rounded border border-[#c8964e]/35 bg-[#faf1e1] px-2 py-1 text-xs font-bold tracking-widest text-[#4a2810] dark:border-[#d7a764]/25 dark:bg-[#2a1508] dark:text-[#fae2a8]">{{ $voter->token }}</code>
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
                                    @if (auth()->user()->isSuperadmin())
                                        <form method="POST" action="{{ route('admin.voters.reset', $voter) }}"
                                              data-confirm="Atur ulang status pemilih {{ $voter->name }}? Pemilih akan dapat memilih kembali. Catatan: suara sebelumnya tidak dapat dihapus karena bersifat anonim — gunakan fitur 'Atur Ulang Data Pemilihan' di Pengaturan jika ingin menghapus seluruh suara.">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-secondary btn-sm" @disabled(! $hasVoted)>
                                                Atur Ulang Status
                                            </button>
                                        </form>
                                    @endif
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
                            <td colspan="6" class="table-td py-10 text-center text-[#6e4e35] dark:text-[#bfa177]">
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
        const checkboxes = Array.from(document.querySelectorAll('[data-voter-checkbox]'));
        const selectedCount = document.getElementById('selected-count');
        const selectedEmailCount = document.getElementById('selected-email-count');
        const selectedDeletableCount = document.getElementById('selected-deletable-count');
        const bulkSendBtn = document.getElementById('bulk-send-btn');
        const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
        const bulkSendForm = document.getElementById('bulk-send-form');
        const bulkDeleteForm = document.getElementById('bulk-delete-form');
        const bulkSendInputs = document.getElementById('bulk-send-inputs');
        const bulkDeleteInputs = document.getElementById('bulk-delete-inputs');

        const populateHiddenIds = (container, ids) => {
            container.replaceChildren(...ids.map((id) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'voter_ids[]';
                input.value = id;
                return input;
            }));
        };

        const syncBulkSelection = () => {
            const checkedBoxes = checkboxes.filter((box) => box.checked);
            const emailIds = checkedBoxes.filter((box) => box.dataset.hasEmail === '1').map((box) => box.value);
            const deletableIds = checkedBoxes.filter((box) => box.dataset.hasVoted === '0').map((box) => box.value);

            selectedCount.textContent = String(checkedBoxes.length);
            selectedEmailCount.textContent = String(emailIds.length);
            selectedDeletableCount.textContent = String(deletableIds.length);

            bulkSendBtn.disabled = emailIds.length === 0;
            bulkDeleteBtn.disabled = deletableIds.length === 0;

            bulkSendForm.dataset.confirm = `Kirim email token ke ${emailIds.length} pemilih terpilih?`;
            bulkDeleteForm.dataset.confirm = `Hapus ${deletableIds.length} pemilih terpilih? Tindakan ini tidak dapat dibatalkan.`;

            populateHiddenIds(bulkSendInputs, emailIds);
            populateHiddenIds(bulkDeleteInputs, deletableIds);

            if (selectAll) {
                selectAll.disabled = checkboxes.length === 0;
                selectAll.checked = checkboxes.length > 0 && checkedBoxes.length === checkboxes.length;
                selectAll.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < checkboxes.length;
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

        const exportMenu = document.querySelector('[data-export-menu]');
        const exportBtn = document.getElementById('export-menu-btn');
        const exportPanel = document.getElementById('export-menu-panel');

        const setExportMenu = (open) => {
            if (!exportBtn || !exportPanel) return;
            exportPanel.classList.toggle('hidden', !open);
            exportBtn.setAttribute('aria-expanded', String(open));
        };

        exportBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            setExportMenu(exportPanel?.classList.contains('hidden'));
        });

        exportPanel?.querySelectorAll('a').forEach((item) => {
            item.addEventListener('click', () => setExportMenu(false));
        });

        document.addEventListener('click', (event) => {
            if (exportMenu && !exportMenu.contains(event.target)) {
                setExportMenu(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setExportMenu(false);
        });
    </script>
@endpush
