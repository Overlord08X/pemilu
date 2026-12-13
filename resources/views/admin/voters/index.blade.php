@extends('layouts.app')

@section('title', 'Pemilih')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen Pemilih</h1>
            <p class="text-sm text-slate-500">
                Kelola data pemilih dan distribusikan token ({{ number_format($voters->total(), 0, ',', '.') }} pemilih). Status mengacu pada pemilihan
                <span class="font-semibold text-slate-700">{{ $election->election_title }}</span>.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.voters.create') }}" class="btn-primary">Tambah Pemilih</a>
            <a href="{{ route('admin.voters.import') }}" class="btn-secondary">Impor CSV</a>
            <a href="{{ route('admin.voters.export') }}" class="btn-secondary">Ekspor CSV</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.voters.index') }}" class="card mb-4 flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="search" class="label">Cari</label>
            <input id="search" name="search" value="{{ $search }}" class="input"
                   placeholder="Nama atau Email">
        </div>
        <div class="sm:w-48">
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                <option value="" @selected($status === '')>Semua</option>
                <option value="sudah" @selected($status === 'sudah')>Sudah Memilih</option>
                <option value="belum" @selected($status === 'belum')>Belum Memilih</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Terapkan</button>
            <a href="{{ route('admin.voters.index') }}" class="btn-secondary">Atur Ulang</a>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Email</th>
                        <th scope="col" class="table-th">Token</th>
                        <th scope="col" class="table-th">Status</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($voters as $voter)
                        @php($hasVoted = in_array($voter->id, $votedIds, true))
                        <tr>
                            <td class="table-td font-semibold text-slate-900">{{ $voter->name }}</td>
                            <td class="table-td">{{ $voter->identifier ?: '-' }}</td>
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
                            <td colspan="5" class="table-td py-10 text-center text-slate-500">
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
