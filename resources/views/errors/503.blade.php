@include('errors.layout', [
    'code' => 503,
    'tone' => 'amber',
    'icon' => 'server',
    'badge' => 'Pemeliharaan Singkat',
    'subtitle' => 'Layanan sedang dipulihkan atau diperbarui.',
    'title' => 'Layanan Sedang Tidak Tersedia',
    'message' => 'Sistem sedang sibuk atau menjalani pemeliharaan singkat agar tetap stabil.',
    'hint' => 'Silakan tunggu sejenak; Anda akan diarahkan kembali ke halaman utama.',
    'seconds' => 10,
    'showDashboard' => false,
    'showReload' => true,
])
