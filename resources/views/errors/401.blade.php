@include('errors.layout', [
    'code' => 401,
    'tone' => 'rose',
    'icon' => 'shield',
    'badge' => 'Autentikasi Diperlukan',
    'subtitle' => 'Silakan masuk terlebih dahulu sebelum melanjutkan.',
    'title' => 'Sesi Belum Terverifikasi',
    'message' => 'Halaman ini memerlukan autentikasi pemilih atau admin yang valid.',
    'hint' => 'Anda akan diarahkan ke halaman utama untuk masuk kembali.',
    'seconds' => 6,
])
