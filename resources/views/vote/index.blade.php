@extends('layouts.voter')

@section('title', 'Bilik Suara')

@section('content')
    <div class="mb-4 rounded-2xl border border-[#c8964e]/45 bg-[#fffdf9]/95 px-4 py-3 text-sm text-[#4a2810] shadow-sm dark:border-[#d7a764]/25 dark:bg-[#1f1007]/95 dark:text-[#eedbc0]">
        Halo, <span class="font-bold text-[#2b1608] dark:text-[#fae2a8]">{{ auth()->user()->name }}</span>. Pilih satu calon ketua.
        <span class="mt-1 block text-xs text-[#6e4e35] dark:text-[#c7a87d]">
            Pemungutan suara ditutup pada {{ \App\Support\DualTime::format($settings->end_time) }}.
        </span>
    </div>

    <form id="vote-form" method="POST" action="{{ route('vote.store') }}">
        @csrf
        <input type="hidden" name="candidate_id" id="candidate-id">
    </form>

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($candidates as $candidate)
            <article class="card flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:border-[#b67926] hover:shadow-md">
                @if ($candidate->photoUrl())
                    <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->label() }}"
                         class="aspect-[4/5] w-full bg-[#f5ead8] object-cover object-[50%_20%] dark:bg-[#2a1508]" loading="lazy" decoding="async">
                @else
                    <div class="flex aspect-[3/1] w-full items-center justify-center bg-gradient-to-br from-[#6e3d16] via-[#9a5b13] to-[#c78d42] text-3xl font-bold text-[#fffdf8] sm:aspect-[16/10] sm:text-4xl">
                        {{ $candidate->candidate_number }}
                    </div>
                @endif

                <div class="flex flex-1 flex-col p-4">
                    <span class="badge self-start bg-[#351c0a]/10 text-[#6e3d16] ring-1 ring-[#c8964e]/45 dark:bg-[#d7a764]/15 dark:text-[#f4c586] dark:ring-[#d7a764]/35">Calon No. {{ $candidate->candidate_number }}</span>

                    <h2 class="mt-2 text-lg font-extrabold tracking-tight text-[#2b1608] dark:text-[#fae2a8]">{{ $candidate->name }}</h2>

                    <details class="mt-3 rounded-xl border border-[#c8964e]/35 bg-[#faf1e1]/75 p-3 text-sm dark:border-[#d7a764]/20 dark:bg-[#29160a]">
                        <summary class="cursor-pointer rounded font-semibold text-[#8c5a26] dark:text-[#f4c586]">Visi &amp; Misi</summary>
                        <div class="mt-2 space-y-2 text-[#4a2810] dark:text-[#dfcaa6]">
                            <p><span class="font-semibold text-[#2b1608] dark:text-[#fae2a8]">Visi:</span> {{ $candidate->vision }}</p>
                            <p class="whitespace-pre-line"><span class="font-semibold text-[#2b1608] dark:text-[#fae2a8]">Misi:</span> {{ $candidate->mission }}</p>
                        </div>
                    </details>

                    <button type="button"
                            class="btn-primary mt-4 w-full"
                            data-choose
                            data-id="{{ $candidate->id }}"
                            data-label="Calon No. {{ $candidate->candidate_number }} ({{ $candidate->name }})">
                        Pilih Kandidat
                    </button>
                </div>
            </article>
        @empty
            <div class="card p-6 text-center text-sm text-[#6e4e35] dark:text-[#c7a87d] sm:col-span-2">
                Belum ada kandidat terdaftar. Silakan hubungi panitia.
            </div>
        @endforelse
    </div>

    <dialog id="confirm-dialog" aria-labelledby="confirm-title" aria-describedby="confirm-text"
            class="w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-[#c8964e]/60 bg-[#fffdf9] p-0 text-[#2b1608] shadow-2xl backdrop:bg-[#140903]/70 dark:border-[#d7a764]/35 dark:bg-[#1f1007] dark:text-[#f4e4c7]">
        <div class="p-5">
            <h3 id="confirm-title" class="text-base font-bold text-[#2b1608] dark:text-[#fae2a8]">Konfirmasi Pilihan</h3>
            <p id="confirm-text" class="mt-2 text-sm leading-relaxed text-[#4a2810] dark:text-[#dfcaa6]"></p>
            <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">
                Pilihan tidak dapat diubah setelah dikirim.
            </p>

            <div class="mt-5 flex gap-2">
                <button type="button" id="confirm-cancel" class="btn-secondary flex-1">Batal</button>
                <button type="button" id="confirm-submit" class="btn-primary flex-1">Ya, Kirim Suara</button>
            </div>
        </div>
    </dialog>
@endsection

@push('scripts')
    <script>
        const dialog = document.getElementById('confirm-dialog');
        const voteForm = document.getElementById('vote-form');
        const candidateInput = document.getElementById('candidate-id');
        const confirmText = document.getElementById('confirm-text');
        const confirmSubmit = document.getElementById('confirm-submit');

        document.querySelectorAll('[data-choose]').forEach((button) => {
            button.addEventListener('click', () => {
                candidateInput.value = button.dataset.id;
                confirmText.textContent = `Apakah Anda yakin memilih ${button.dataset.label}?`;
                dialog.showModal();
            });
        });

        document.getElementById('confirm-cancel').addEventListener('click', () => dialog.close());

        confirmSubmit.addEventListener('click', () => {
            // Cegah kiriman ganda setelah pengguna menekan tombol.
            confirmSubmit.disabled = true;
            confirmSubmit.textContent = 'Mengirim...';
            voteForm.requestSubmit();
        });
    </script>
@endpush
