@include('errors.layout', [
    'code' => 419,
    'tone' => 'amber',
    'icon' => 'clock',
    'badge' => 'Sesi Kedaluwarsa',
    'subtitle' => 'Token keamanan halaman perlu diperbarui.',
    'title' => 'Sesi Halaman Berakhir',
    'message' => 'Halaman terlalu lama dibiarkan terbuka atau formulir dikirim setelah sesi kedaluwarsa.',
    'hint' => 'Anda akan diarahkan ke halaman utama untuk mendapatkan halaman masuk yang baru.',
    'seconds' => 5,
    'showReload' => false,
])
