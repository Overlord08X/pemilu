@extends('layouts.app')

@section('title', 'Catatan Audit')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Catatan Audit</h1>
        <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">Riwayat tindakan administratif. Pilihan suara pemilih tidak pernah dicatat.</p>
    </div>

    <form method="GET" action="{{ route('superadmin.audit.index') }}" class="card mb-4 flex flex-col gap-3 p-4 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="search" class="label">Cari</label>
            <input id="search" name="search" value="{{ $search }}" class="input" placeholder="Aksi atau deskripsi">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">Cari</button>
            <a href="{{ route('superadmin.audit.index') }}" class="btn-secondary">Atur Ulang</a>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#c8964e]/35 dark:divide-[#d7a764]/20">
                <thead class="bg-[#faf1e1] dark:bg-[#29160a]">
                    <tr>
                        <th scope="col" class="table-th">Waktu</th>
                        <th scope="col" class="table-th">Aktor</th>
                        <th scope="col" class="table-th">Aksi</th>
                        <th scope="col" class="table-th">Deskripsi</th>
                        <th scope="col" class="table-th">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c8964e]/20 bg-[#fffdf9] dark:divide-[#d7a764]/15 dark:bg-[#1f1007]">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="table-td whitespace-nowrap text-[#6e4e35] dark:text-[#bfa177]">{{ \App\Support\DualTime::format($log->created_at, 'd M Y, H:i:s') }}</td>
                            <td class="table-td">
                                <p class="font-semibold text-[#2b1608] dark:text-[#faeed7]">{{ $log->actor?->name ?? 'Sistem' }}</p>
                                <p class="text-xs text-[#6e4e35] dark:text-[#bfa177]">{{ $log->actor?->role }}</p>
                            </td>
                            <td class="table-td">
                                <code class="rounded border border-[#c8964e]/35 bg-[#faf1e1] px-2 py-1 text-xs text-[#4a2810] dark:border-[#d7a764]/25 dark:bg-[#2a1508] dark:text-[#fae2a8]">{{ $log->action }}</code>
                            </td>
                            <td class="table-td max-w-md">{{ $log->description }}</td>
                            <td class="table-td text-xs text-[#6e4e35] dark:text-[#bfa177]">{{ $log->ip_address ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-td py-10 text-center text-[#6e4e35] dark:text-[#bfa177]">Belum ada catatan audit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
