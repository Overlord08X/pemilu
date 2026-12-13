Halo, {{ $voter->name }}.

Berikut adalah token unik Anda untuk masuk ke bilik suara {{ $election->election_title }}:

TOKEN LOGIN: {{ $voter->token }}

Buka halaman voting di:
{{ route('home') }}

Jadwal Pemilihan:
{{ $election->start_time->translatedFormat('d F Y, H:i') }} - {{ $election->end_time->translatedFormat('d F Y, H:i') }} WIB

Penting: Token bersifat rahasia pribadi dan hanya dapat digunakan satu kali memilih. Jangan bagikan token ini kepada siapa pun.
