@extends('layouts.app')

@section('title', 'Kandidat')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Manajemen Kandidat</h1>
            <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
                Kelola calon ketua beserta visi dan misi untuk pemilihan
                <span class="font-semibold text-[#4a2810] dark:text-[#faeed7]">{{ $election->election_title }}</span>.
            </p>
            @unless ($election->is_active)
                <p class="mt-1 text-xs font-semibold text-[#9a5b13] dark:text-[#f4c586]">
                    Pemilihan ini belum aktif — kandidat bisa disiapkan lebih dulu, lalu diaktifkan dari
                    <a href="{{ route('superadmin.settings.edit') }}" class="underline">Pengaturan Pemilihan</a>.
                </p>
            @endunless
        </div>
        <a href="{{ route('admin.candidates.create', ['election_id' => $election->id]) }}" class="btn-primary">Tambah Kandidat</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#c8964e]/35 dark:divide-[#d7a764]/20">
                <thead class="bg-[#faf1e1] dark:bg-[#29160a]">
                    <tr>
                        <th scope="col" class="table-th">No. Urut</th>
                        <th scope="col" class="table-th">Foto</th>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Visi</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c8964e]/20 bg-[#fffdf9] dark:divide-[#d7a764]/15 dark:bg-[#1f1007]">
                    @forelse ($candidates as $candidate)
                        <tr>
                            <td class="table-td font-bold text-[#2b1608] dark:text-[#fae2a8]">{{ $candidate->candidate_number }}</td>
                            <td class="table-td">
                                @if ($candidate->photoUrl())
                                    <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->name }}" class="h-10 w-10 rounded-lg object-cover object-[50%_25%] ring-1 ring-[#c8964e]/40">
                                @else
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#faf1e1] text-xs font-bold text-[#8c5a26] dark:bg-[#2a1508] dark:text-[#f4c586]">
                                        {{ $candidate->candidate_number }}
                                    </span>
                                @endif
                            </td>
                            <td class="table-td">
                                <p class="font-semibold text-[#2b1608] dark:text-[#faeed7]">{{ $candidate->name }}</p>
                            </td>
                            <td class="table-td max-w-xs">
                                <p class="line-clamp-2 text-xs text-[#6e4e35] dark:text-[#bfa177]">{{ $candidate->vision }}</p>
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
                            <td colspan="5" class="table-td py-10 text-center text-[#6e4e35] dark:text-[#bfa177]">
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
