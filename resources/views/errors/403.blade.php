@php
    $customMessage = isset($exception) && method_exists($exception, 'getMessage') ? trim((string) $exception->getMessage()) : '';
@endphp

@include('errors.layout', [
    'code' => 403,
    'tone' => 'rose',
    'icon' => 'shield',
    'badge' => 'Akses Diblokir',
    'subtitle' => 'Demi keamanan pemilihan, halaman ini dibatasi.',
    'title' => 'Akses Ditolak',
    'message' => $customMessage !== '' ? $customMessage : 'Anda tidak memiliki izin untuk membuka halaman atau menjalankan tindakan ini.',
    'hint' => 'Jika Anda pemilih, gunakan halaman utama untuk masuk dengan token pemilihan.',
    'seconds' => 8,
])
