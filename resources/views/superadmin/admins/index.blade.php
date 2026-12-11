@extends('layouts.app')

@section('title', 'Kelola Admin')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Kelola Akun Admin</h1>
            <p class="text-sm text-slate-500">
                Akun admin memiliki akses ke kandidat, pemilih, dan monitoring. Reset password mengatur kata sandi menjadi <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-700">123456</code>.
            </p>
        </div>
        <a href="{{ route('superadmin.admins.create') }}" class="btn-primary">Tambah Admin</a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="table-th">Nama</th>
                        <th scope="col" class="table-th">Email</th>
                        <th scope="col" class="table-th">Dibuat</th>
                        <th scope="col" class="table-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($admins as $admin)
                        <tr>
                            <td class="table-td font-semibold text-slate-900">{{ $admin->name }}</td>
                            <td class="table-td">{{ $admin->email }}</td>
                            <td class="table-td text-slate-500">{{ $admin->created_at->translatedFormat('d M Y') }}</td>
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
                            <td colspan="4" class="table-td py-10 text-center text-slate-500">Belum ada akun admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $admins->links() }}</div>
@endsection
