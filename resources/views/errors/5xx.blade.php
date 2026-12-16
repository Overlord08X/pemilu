@php
    $statusCode = isset($exception) && method_exists($exception, 'getStatusCode') ? (int) $exception->getStatusCode() : 500;
@endphp

@include('errors.layout', [
    'code' => $statusCode,
    'tone' => 'rose',
    'icon' => 'server',
    'badge' => 'Kendala Server',
    'subtitle' => 'Server sedang memulihkan layanan.',
    'title' => 'Terjadi Gangguan Sementara',
    'message' => 'Layanan belum dapat merespons dengan sempurna saat ini.',
    'hint' => 'Anda akan diarahkan ke halaman utama secara otomatis dalam beberapa detik.',
    'seconds' => 10,
    'showDashboard' => false,
    'showReload' => true,
])
