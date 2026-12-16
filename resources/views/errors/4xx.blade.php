@php
    $statusCode = isset($exception) && method_exists($exception, 'getStatusCode') ? (int) $exception->getStatusCode() : 400;
@endphp

@include('errors.layout', [
    'code' => $statusCode,
    'tone' => 'indigo',
    'icon' => 'shield',
    'badge' => 'Permintaan Tidak Valid',
    'subtitle' => 'Permintaan tidak dapat dilanjutkan.',
    'title' => 'Halaman Tidak Dapat Diproses',
    'message' => 'Permintaan ke halaman ini tidak valid atau aksesnya dibatasi.',
    'hint' => 'Silakan kembali ke halaman utama dan ulangi langkah Anda.',
    'seconds' => 8,
])
