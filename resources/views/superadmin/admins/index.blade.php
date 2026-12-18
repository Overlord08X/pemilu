@extends('layouts.app')

@section('title', 'Kelola Admin')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Kelola Akun Admin</h1>
            <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
                Akun admin memiliki akses ke kandidat, pemilih, dan monitoring. Reset password mengatur kata sandi menjadi <code class="rounded border border-[#c8964e]/35 bg-[#faf1e1] px-1.5 py-0.5 font-mono text-xs text-[#4a2810] dark:bg-[#2a1508] dark:text-[#fae2a8]">123456</code>.
            </p>
        </div>
        <a href="{{ route('superadmin.admins.create') }}" class="btn-primary">Tambah Admin</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#c8964e]/35 dark:divide-[#d7a764]/20">
                <thead class="bg-[#faf1e1] dark:bg-[#29160a]">
                    <tr>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Email</th>
                        <th scope="col" class="table-th">Dibuat</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c8964e]/20 bg-[#fffdf9] dark:divide-[#d7a764]/15 dark:bg-[#1f1007]">
                    @forelse ($admins as $admin)
                        <tr>
                            <td class="table-td font-semibold text-[#2b1608] dark:text-[#faeed7]">{{ $admin->name }}</td>
                            <td class="table-td">{{ $admin->email }}</td>
                            <td class="table-td text-[#6e4e35] dark:text-[#bfa177]">{{ $admin->created_at->translatedFormat('d M Y') }}</td>
                            <td class="table-td">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('superadmin.admins.edit', $admin) }}" class="btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('superadmin.admins.reset-password', $admin) }}"
                                          data-confirm="Reset kata sandi admin {{ $admin->email }} menjadi 123456?">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-secondary btn-sm">Reset Password</button>
                                    </form>
                                    <form method="POST" action="{{ route('superadmin.admins.destroy', $admin) }}"
                                          data-confirm="Hapus akun admin {{ $admin->email }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="table-td py-10 text-center text-[#6e4e35] dark:text-[#bfa177]">Belum ada akun admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $admins->links() }}</div>
@endsection
