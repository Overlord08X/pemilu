@extends('layouts.guest')

@section('title', 'Akses Ditolak')
@section('subtitle', 'Anda tidak memiliki izin untuk mengakses halaman ini.')

@section('content')
    <div class="text-center">
        <span class="badge bg-rose-100 text-rose-700">403</span>
        <h2 class="mt-3 text-xl font-bold text-slate-900 dark:text-white">Akses Ditolak</h2>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}</p>
        <a href="{{ route('home') }}" class="btn-primary mt-6">Kembali ke Halaman Utama</a>
    </div>
@endsection
