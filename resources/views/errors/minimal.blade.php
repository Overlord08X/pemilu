@php
    $statusCode = isset($exception) && method_exists($exception, 'getStatusCode') ? (int) $exception->getStatusCode() : 500;
@endphp

@include('errors.layout', [
    'code' => $statusCode,
    'tone' => $statusCode >= 500 ? 'rose' : 'indigo',
    'icon' => $statusCode >= 500 ? 'server' : 'shield',
    'badge' => 'Pemberitahuan',
    'subtitle' => 'Permintaan dialihkan kembali ke halaman utama.',
    'title' => 'Halaman Tidak Dapat Ditampilkan',
    'message' => 'Terjadi kendala saat membuka halaman ini.',
    'hint' => 'Silakan kembali ke halaman utama untuk melanjutkan.',
    'seconds' => 8,
])
