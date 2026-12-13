@extends('layouts.app')

@section('title', $voter->exists ? 'Ubah Pemilih' : 'Tambah Pemilih')

@section('content')
    @php($editing = $voter->exists)

    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">{{ $editing ? 'Ubah Pemilih' : 'Tambah Pemilih' }}</h1>
        <p class="text-sm text-slate-500">
            {{ $editing ? 'Perbarui nama atau alamat email pemilih. Token login tetap sama.' : 'Token 8 karakter dibuat otomatis oleh sistem.' }}
        </p>
    </div>

    <form method="POST"
          action="{{ $editing ? route('admin.voters.update', $voter) : route('admin.voters.store') }}"
          class="card max-w-xl space-y-4 p-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="name" class="label">Nama Lengkap</label>
            <input id="name" name="name" required maxlength="120" value="{{ old('name', $voter->name) }}" class="input">
        </div>

        <div>
            <label for="identifier" class="label">Email <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="identifier" type="email" name="identifier" maxlength="190" value="{{ old('identifier', $voter->identifier) }}" class="input"
                   placeholder="Contoh: nama@gmail.com">
            <p class="mt-1 text-xs text-slate-500">Dipakai sebagai penanda di daftar dan berkas ekspor. Pemilih tetap masuk hanya dengan token.</p>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            <button type="submit" class="btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Simpan & Buat Token' }}</button>
            <a href="{{ route('admin.voters.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
