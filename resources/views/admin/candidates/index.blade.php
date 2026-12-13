@extends('layouts.app')

@section('title', 'Kandidat')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Manajemen Kandidat</h1>
            <p class="text-sm text-slate-500">
                Kelola pasangan calon beserta visi dan misi untuk pemilihan
                <span class="font-semibold text-slate-700">{{ $election->election_title }}</span>.
            </p>
            @unless ($election->is_active)
                <p class="mt-1 text-xs font-semibold text-amber-700">
                    Pemilihan ini belum aktif — kandidat bisa disiapkan lebih dulu, lalu diaktifkan dari
                    <a href="{{ route('superadmin.settings.edit') }}" class="underline">Pengaturan Pemilihan</a>.
                </p>
            @endunless
        </div>
        <a href="{{ route('admin.candidates.create', ['election_id' => $election->id]) }}" class="btn-primary">Tambah Kandidat</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="table-th">No. Urut</th>
                        <th scope="col" class="table-th">Foto</th>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Visi</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($candidates as $candidate)
                        <tr>
                            <td class="table-td font-bold text-slate-900">{{ $candidate->candidate_number }}</td>
                            <td class="table-td">
                                @if ($candidate->photoUrl())
                                    <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->name }}" class="h-10 w-10 rounded-lg object-cover object-[50%_25%]">
                                @else
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-500">
                                        {{ $candidate->candidate_number }}
                                    </span>
                                @endif
                            </td>
                            <td class="table-td">
                                <p class="font-semibold text-slate-900">{{ $candidate->name }}</p>
                                <p class="text-xs text-slate-500">{{ $candidate->vice_name ?: 'Tanpa wakil' }}</p>
                            </td>
                            <td class="table-td max-w-xs">
                                <p class="line-clamp-2 text-xs text-slate-500">{{ $candidate->vision }}</p>
                            </td>
                            <td class="table-td">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.candidates.edit', ['candidate' => $candidate, 'election_id' => $election->id]) }}" class="btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.candidates.destroy', ['candidate' => $candidate, 'election_id' => $election->id]) }}"
                                          data-confirm="Hapus kandidat {{ $candidate->name }}? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-td py-10 text-center text-slate-500">
                                Belum ada kandidat. Tambahkan kandidat terlebih dahulu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $candidates->links() }}</div>
@endsection
