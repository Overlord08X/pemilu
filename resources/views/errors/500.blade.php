@include('errors.layout', [
    'code' => 500,
    'tone' => 'rose',
    'icon' => 'server',
    'badge' => 'Gangguan Sistem',
    'subtitle' => 'Server mengalami kendala tak terduga.',
    'title' => 'Terjadi Kesalahan pada Server',
    'message' => 'Permintaan Anda belum dapat diproses karena kendala teknis sementara di server.',
    'hint' => 'Data pemilihan tetap aman. Anda akan diarahkan kembali ke halaman utama.',
    'seconds' => 10,
    'showDashboard' => false,
    'showReload' => true,
])
