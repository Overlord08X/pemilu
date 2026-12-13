@extends('layouts.app')

@section('title', 'Catatan Audit')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Catatan Audit</h1>
        <p class="text-sm text-slate-500">Riwayat tindakan administratif. Pilihan suara pemilih tidak pernah dicatat.</p>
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
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="table-th">Waktu</th>
                        <th scope="col" class="table-th">Aktor</th>
                        <th scope="col" class="table-th">Aksi</th>
                        <th scope="col" class="table-th">Deskripsi</th>
                        <th scope="col" class="table-th">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="table-td whitespace-nowrap text-slate-500">{{ \App\Support\DualTime::format($log->created_at, 'd M Y, H:i:s') }}</td>
                            <td class="table-td">
                                <p class="font-semibold text-slate-900">{{ $log->actor?->name ?? 'Sistem' }}</p>
                                <p class="text-xs text-slate-500">{{ $log->actor?->role }}</p>
                            </td>
                            <td class="table-td">
                                <code class="rounded bg-slate-100 px-2 py-1 text-xs text-slate-700">{{ $log->action }}</code>
                            </td>
                            <td class="table-td max-w-md">{{ $log->description }}</td>
                            <td class="table-td text-xs text-slate-500">{{ $log->ip_address ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-td py-10 text-center text-slate-500">Belum ada catatan audit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
