@extends('layouts.app')

@section('title', $admin->exists ? 'Ubah Admin' : 'Tambah Admin')

@section('content')
    @php($editing = $admin->exists)

    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">{{ $editing ? 'Ubah Admin' : 'Tambah Admin' }}</h1>
        <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
            {{ $editing ? 'Kosongkan kata sandi jika tidak ingin mengubahnya.' : 'Akun admin baru dapat langsung digunakan untuk masuk.' }}
        </p>
    </div>

    <form method="POST"
          action="{{ $editing ? route('superadmin.admins.update', $admin) : route('superadmin.admins.store') }}"
          class="card max-w-xl space-y-4 p-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="name" class="label">Nama</label>
            <input id="name" name="name" required maxlength="120" value="{{ old('name', $admin->name) }}" class="input">
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" required maxlength="190" value="{{ old('email', $admin->email) }}" class="input">
        </div>

        <div>
            <label for="password" class="label">
                Kata Sandi
                @unless ($editing)
                    <span class="font-normal text-[#8c5a26]/80 dark:text-[#bfa177]">(min. 8 karakter)</span>
                @endunless
            </label>
            <input id="password" type="password" name="password" autocomplete="new-password"
                   @required(! $editing) class="input">
        </div>

        <div>
            <label for="password_confirmation" class="label">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   autocomplete="new-password" @required(! $editing) class="input">
        </div>

        <div class="flex flex-wrap gap-2 border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
            <button type="submit" class="btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Admin' }}</button>
            <a href="{{ route('superadmin.admins.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
