@extends('layouts.guest')

@section('title', 'Terlalu Banyak Percobaan')
@section('subtitle', 'Demi keamanan, permintaan Anda dibatasi sementara.')

@section('content')
    <div class="text-center">
        <span class="badge bg-amber-100 text-amber-700">429</span>
        <h2 class="mt-3 text-lg font-bold text-slate-900">Terlalu Banyak Percobaan</h2>
        <p class="mt-2 text-sm text-slate-600">
            Anda telah mencoba terlalu sering. Silakan tunggu sekitar satu menit lalu coba kembali.
        </p>
        <a href="{{ route('home') }}" class="btn-primary mt-6">Kembali</a>
    </div>
@endsection
