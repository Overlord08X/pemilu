@extends('layouts.voter')

@section('title', 'Bilik Suara')

@section('content')
    <div class="mb-4 rounded-2xl bg-white/95 px-4 py-3 text-sm text-slate-700 shadow-sm ring-1 ring-black/5 backdrop-blur dark:bg-slate-900/90 dark:text-slate-300 dark:ring-white/10">
        Halo, <span class="font-semibold text-slate-900">{{ auth()->user()->name }}</span>. Pilih satu pasangan calon.
        <span class="mt-1 block text-xs text-slate-500">
            Pemungutan suara ditutup pada {{ $settings->end_time->translatedFormat('d F Y, H:i') }} WIB.
        </span>
    </div>

    <form id="vote-form" method="POST" action="{{ route('vote.store') }}">
        @csrf
        <input type="hidden" name="candidate_id" id="candidate-id">
    </form>

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($candidates as $candidate)
            <article class="card flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
                @if ($candidate->photoUrl())
                    <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->label() }}"
                         class="aspect-[16/10] w-full bg-slate-100 object-cover object-[50%_38%]" loading="lazy" decoding="async">
                @else
                    <div class="flex aspect-[3/1] w-full items-center justify-center bg-gradient-to-br from-indigo-500 to-indigo-700 text-3xl font-bold text-white sm:aspect-[16/10] sm:text-4xl">
                        {{ $candidate->candidate_number }}
                    </div>
                @endif

                <div class="flex flex-1 flex-col p-4">
                    <span class="badge self-start bg-indigo-100 text-indigo-700">Paslon No. {{ $candidate->candidate_number }}</span>

                    <h2 class="mt-2 text-lg font-bold tracking-tight text-slate-900">{{ $candidate->name }}</h2>
                    @if ($candidate->vice_name)
                        <p class="text-sm text-slate-500">Wakil: {{ $candidate->vice_name }}</p>
                    @endif

                    <details class="mt-3 rounded-xl bg-slate-50 p-3 text-sm">
                        <summary class="cursor-pointer rounded font-semibold text-indigo-700">Visi &amp; Misi</summary>
                        <div class="mt-2 space-y-2 text-slate-600">
                            <p><span class="font-semibold text-slate-800">Visi:</span> {{ $candidate->vision }}</p>
                            <p class="whitespace-pre-line"><span class="font-semibold text-slate-800">Misi:</span> {{ $candidate->mission }}</p>
                        </div>
                    </details>

                    <button type="button"
                            class="btn-primary mt-4 w-full"
                            data-choose
                            data-id="{{ $candidate->id }}"
                            data-label="Paslon No. {{ $candidate->candidate_number }} ({{ $candidate->name }})">
                        Pilih Kandidat
                    </button>
                </div>
            </article>
        @empty
            <div class="card p-6 text-center text-sm text-slate-600 sm:col-span-2">
                Belum ada kandidat terdaftar. Silakan hubungi panitia.
            </div>
        @endforelse
    </div>

    <dialog id="confirm-dialog" aria-labelledby="confirm-title" aria-describedby="confirm-text"
            class="w-[calc(100%-2rem)] max-w-sm rounded-2xl p-0 backdrop:bg-slate-900/60">
        <div class="p-5">
            <h3 id="confirm-title" class="text-base font-bold text-slate-900">Konfirmasi Pilihan</h3>
            <p id="confirm-text" class="mt-2 text-sm leading-relaxed text-slate-600"></p>
            <p class="mt-2 rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700">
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
