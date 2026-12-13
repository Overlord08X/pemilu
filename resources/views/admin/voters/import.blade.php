@extends('layouts.app')

@section('title', 'Impor Pemilih')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Impor Pemilih dari CSV</h1>
        <p class="text-sm text-slate-500">Token unik dibuat otomatis untuk setiap baris yang berhasil diimpor.</p>
    </div>

    <form method="POST" action="{{ route('admin.voters.import.store') }}" enctype="multipart/form-data"
          class="card max-w-xl space-y-4 p-5">
        @csrf

        <div>
            <label for="file" class="label">Berkas CSV</label>
            <input id="file" type="file" name="file" accept=".csv,text/csv" required
                   class="input file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
        </div>

        <div class="rounded-lg bg-slate-50 p-4 text-sm text-slate-600">
            <p class="font-semibold text-slate-800">Format berkas</p>
            <p class="mt-1">Baris pertama harus berisi header <code class="font-mono">name,email</code> (mendukung pemisah koma atau titik koma).</p>
            <pre class="mt-2 overflow-x-auto rounded bg-white p-3 font-mono text-xs text-slate-700">name,email
Annisa Luthfi Aulia,aluthfiaulia14@gmail.com
Adrian Al Zahran Siregar,adrianalzahran@gmail.com</pre>
            <p class="mt-2 text-xs text-slate-500">
                Baris dengan email kosong, tidak valid, atau duplikat akan dilewati dan dilaporkan pada ringkasan impor.
            </p>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            <button type="submit" class="btn-primary">Impor Sekarang</button>
            <a href="{{ route('admin.voters.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
