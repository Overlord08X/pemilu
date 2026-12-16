@include('errors.layout', [
    'code' => 405,
    'tone' => 'amber',
    'icon' => 'clock',
    'badge' => 'Metode Tidak Diizinkan',
    'subtitle' => 'Alamat ini tidak dapat dibuka langsung.',
    'title' => 'Permintaan Tidak Sesuai',
    'message' => 'Halaman ini hanya memproses pengiriman formulir dan tidak dapat diakses langsung melalui tautan.',
    'hint' => 'Silakan kembali ke halaman utama untuk memulai langkah dengan benar.',
    'seconds' => 6,
])
