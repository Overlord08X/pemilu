@extends('layouts.app')

@section('title', $candidate->exists ? 'Ubah Kandidat' : 'Tambah Kandidat')

@section('content')
    @php($editing = $candidate->exists)

    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">{{ $editing ? 'Ubah Kandidat' : 'Tambah Kandidat' }}</h1>
        <p class="text-sm text-slate-500">
            Pemilihan: <span class="font-semibold text-slate-700">{{ $election->election_title }}</span>
            @unless ($election->is_active)
                <span class="ml-1 badge bg-amber-100 text-amber-700">Belum aktif</span>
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
                <label for="name" class="label">Nama Ketua</label>
                <input id="name" name="name" required maxlength="120"
                       value="{{ old('name', $candidate->name) }}" class="input">
            </div>
        </div>

        <div>
            <label for="vice_name" class="label">Nama Wakil <span class="font-normal text-slate-400">(opsional)</span></label>
            <input id="vice_name" name="vice_name" maxlength="120"
                   value="{{ old('vice_name', $candidate->vice_name) }}" class="input">
        </div>

        <div>
            <label for="vision" class="label">Visi</label>
            <textarea id="vision" name="vision" rows="3" required maxlength="5000" class="input">{{ old('vision', $candidate->vision) }}</textarea>
        </div>

        <div>
            <label for="mission" class="label">Misi</label>
            <textarea id="mission" name="mission" rows="5" required maxlength="5000" class="input">{{ old('mission', $candidate->mission) }}</textarea>
            <p class="mt-1 text-xs text-slate-500">Tuliskan satu poin misi per baris.</p>
        </div>

        <div>
            <label for="photo" class="label">Foto <span class="font-normal text-slate-400">(JPG, PNG, WEBP &mdash; maks. 2 MB)</span></label>
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="input file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
            @if ($candidate->photoUrl())
                <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->name }}"
                     class="mt-3 h-24 w-24 rounded-lg object-cover object-[50%_38%]">
            @endif
        </div>

        <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            <button type="submit" class="btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Kandidat' }}</button>
            <a href="{{ route('admin.candidates.index', ['election_id' => $election->id]) }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
