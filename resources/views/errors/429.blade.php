@php
    $retryAfter = isset($exception) && method_exists($exception, 'getHeaders')
        ? (int) ($exception->getHeaders()['Retry-After'] ?? 15)
        : 15;
    $waitHint = $retryAfter > 0
        ? "Silakan tunggu sekitar {$retryAfter} detik sebelum mencoba mengirim ulang formulir."
        : 'Silakan tunggu beberapa saat lalu coba kembali.';
@endphp

@include('errors.layout', [
    'code' => 429,
    'tone' => 'amber',
    'icon' => 'gauge',
    'badge' => 'Dibatasi Sementara',
    'subtitle' => 'Sistem perlindungan lalu lintas sedang menjaga kestabilan server.',
    'title' => 'Terlalu Banyak Permintaan',
    'message' => 'Permintaan dari koneksi Anda berlangsung terlalu cepat dalam waktu singkat.',
    'hint' => $waitHint,
    'seconds' => min(max($retryAfter, 8), 12),
    'showReload' => true,
])
