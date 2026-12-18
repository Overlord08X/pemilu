@extends('layouts.app')

@section('title', 'Impor Pemilih')

@section('content')
    <div class="mb-5">
        <h1 class="text-xl font-extrabold text-[#2b1608] dark:text-[#fae2a8]">Impor Pemilih dari CSV</h1>
        <p class="text-sm text-[#6e4e35] dark:text-[#c7a87d]">Token unik dibuat otomatis untuk setiap baris yang berhasil diimpor.</p>
    </div>

    <form method="POST" action="{{ route('admin.voters.import.store') }}" enctype="multipart/form-data"
          class="card max-w-xl space-y-4 p-5">
        @csrf

        <div>
            <label for="file" class="label">Berkas CSV</label>
            <input id="file" type="file" name="file" accept=".csv,text/csv" required
                   class="input file:mr-3 file:rounded-lg file:border-0 file:bg-[#faf1e1] file:px-3 file:py-2 file:text-sm file:font-semibold file:text-[#8c5a26] hover:file:bg-[#f2e2c4] dark:file:bg-[#2a1508] dark:file:text-[#f4c586]">
        </div>

        <div class="rounded-xl border border-[#c8964e]/35 bg-[#faf1e1]/75 p-4 text-sm text-[#4a2810] dark:border-[#d7a764]/20 dark:bg-[#29160a] dark:text-[#dfcaa6]">
            <p class="font-semibold text-[#2b1608] dark:text-[#fae2a8]">Format berkas</p>
            <p class="mt-1">Baris pertama harus berisi header <code class="font-mono">name,email</code> (mendukung pemisah koma atau titik koma).</p>
            <pre class="mt-2 overflow-x-auto rounded border border-[#c8964e]/30 bg-[#fffdf9] p-3 font-mono text-xs text-[#4a2810] dark:border-[#d7a764]/20 dark:bg-[#1f1007] dark:text-[#eedbc0]">name,email
Annisa Luthfi Aulia,aluthfiaulia14@gmail.com
Adrian Al Zahran Siregar,adrianalzahran@gmail.com</pre>
            <p class="mt-2 text-xs text-[#6e4e35] dark:text-[#bfa177]">
                Baris dengan email kosong, tidak valid, atau duplikat akan dilewati dan dilaporkan pada ringkasan impor.
            </p>
        </div>

        <div class="flex flex-wrap gap-2 border-t border-[#c8964e]/35 pt-4 dark:border-[#d7a764]/20">
            <button type="submit" class="btn-primary">Impor Sekarang</button>
            <a href="{{ route('admin.voters.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
