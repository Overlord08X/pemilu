Halo, {{ $voter->name }}.

Berikut adalah token unik Anda untuk masuk ke bilik suara {{ $election->election_title }}:

TOKEN LOGIN: {{ $voter->token }}

Buka halaman voting di:
{{ route('home') }}

Jadwal Pemilihan:
{{ \App\Support\DualTime::range($election->start_time, $election->end_time) }}

Penting: Token bersifat rahasia pribadi dan hanya dapat digunakan satu kali memilih. Jangan bagikan token ini kepada siapa pun.
