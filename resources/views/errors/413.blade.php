@include('errors.layout', [
    'code' => 413,
    'tone' => 'amber',
    'icon' => 'upload',
    'badge' => 'Berkas Terlalu Besar',
    'subtitle' => 'Ukuran unggahan melebihi batas server.',
    'title' => 'Ukuran Berkas Melebihi Batas',
    'message' => 'Berkas yang Anda unggah terlalu besar untuk diproses (batas maksimal 6 MB).',
    'hint' => 'Kompres atau perkecil ukuran berkas terlebih dahulu sebelum mencoba kembali.',
    'seconds' => 10,
])
