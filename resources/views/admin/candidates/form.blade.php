@extends('layouts.app')

@section('title', $candidate->exists ? 'Ubah Kandidat' : 'Tambah Kandidat')

@section('content')
    @php($editing = $candidate->exists)

    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">{{ $editing ? 'Ubah Kandidat' : 'Tambah Kandidat' }}</h1>
        <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">
            Pemilihan: <span class="font-semibold text-[#4a2810] dark:text-[#faeed7]">{{ $election->election_title }}</span>
            @unless ($election->is_active)
                <span class="ml-1 badge bg-amber-100 text-amber-800">Belum aktif</span>
            @endunless
        </p>
    </div>

    <form method="POST"
          action="{{ $editing
              ? route('admin.candidates.update', ['candidate' => $candidate, 'election_id' => $election->id])
              : route('admin.candidates.store', ['election_id' => $election->id]) }}"
          enctype="multipart/form-data"
          class="card max-w-2xl space-y-4 p-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="candidate_number" class="label">Nomor Urut</label>
                <input id="candidate_number" type="number" name="candidate_number" min="1" max="999" required
                       value="{{ old('candidate_number', $candidate->candidate_number) }}" class="input">
            </div>
            <div class="sm:col-span-2">
                <label for="name" class="label">Nama Calon Ketua</label>
                <input id="name" name="name" required maxlength="120"
                       value="{{ old('name', $candidate->name) }}" class="input">
            </div>
        </div>

        <div>
            <label for="vision" class="label">Visi</label>
            <textarea id="vision" name="vision" rows="3" required maxlength="5000" class="input">{{ old('vision', $candidate->vision) }}</textarea>
        </div>

        <div>
            <label for="mission" class="label">Misi</label>
            <textarea id="mission" name="mission" rows="5" required maxlength="5000" class="input">{{ old('mission', $candidate->mission) }}</textarea>
            <p class="mt-1 text-xs text-[#6e4e35] dark:text-[#bfa177]">Tuliskan satu poin misi per baris.</p>
        </div>

        <div>
            <label for="photo" class="label">Foto <span class="font-normal text-[#8c5a26]/80 dark:text-[#bfa177]">(JPG, PNG, WEBP &mdash; maks. 2 MB)</span></label>
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="input file:mr-3 file:rounded-lg file:border-0 file:bg-[#faf1e1] file:px-3 file:py-2 file:text-sm file:font-semibold file:text-[#8c5a26] hover:file:bg-[#f2e2c4] dark:file:bg-[#2a1508] dark:file:text-[#f4c586]">
            @if ($candidate->photoUrl())
                <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->name }}"
                     class="mt-3 h-24 w-24 rounded-lg object-cover object-[50%_25%] ring-1 ring-[#c8964e]/40">
            @endif
        </div>

        <div class="flex flex-wrap gap-2 border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
            <button type="submit" class="btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Kandidat' }}</button>
            <a href="{{ route('admin.candidates.index', ['election_id' => $election->id]) }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
