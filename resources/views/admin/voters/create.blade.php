@extends('layouts.app')

@section('title', 'Tambah Pemilih')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Tambah Pemilih</h1>
        <p class="text-sm text-slate-500">Token 8 karakter dibuat otomatis oleh sistem.</p>
    </div>

    <form method="POST" action="{{ route('admin.voters.store') }}" class="card max-w-xl space-y-4 p-5">
        @csrf

        <div>
            <label for="name" class="label">Nama Lengkap</label>
            <input id="name" name="name" required maxlength="120" value="{{ old('name') }}" class="input">
        </div>

        <div>
            <label for="identifier" class="label">NIP / ID Karyawan <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="identifier" name="identifier" maxlength="100" value="{{ old('identifier') }}" class="input"
                   placeholder="Contoh: KRY011">
            <p class="mt-1 text-xs text-slate-500">Dipakai sebagai penanda di daftar dan berkas ekspor. Pemilih tetap masuk hanya dengan token.</p>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            <button type="submit" class="btn-primary">Simpan &amp; Buat Token</button>
            <a href="{{ route('admin.voters.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
