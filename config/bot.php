<?php

// Aturan bot verifikasi laporan
return [
    'bobot' => [
        'foto_duplikat' => 50,
        'gps_tidak_cocok' => 30,
        'akun_baru' => 10,
        'perangkat_banyak_akun' => 20,
        // tiga di bawah ini usulan, angkanya belum ada di dokumen tim
        'foto_lama' => 20,
        'terlalu_banyak_laporan' => 20,
        'tanpa_foto' => 31,
    ],

    'batas_tingkat_1' => 30,   // skor 0-30: lolos
    'batas_tingkat_2' => 60,   // skor 31-60: ditandai, di atasnya ditahan

    'jarak_gps_meter' => 500,
    'umur_foto_jam' => 24,
    'selisih_hash_maks' => 5,
    'akun_per_perangkat' => 3,
    'banyak_laporan_per_hari' => 5,
    'batas_harian_akun_baru' => 3,

    // Admin sementara, isi di .env: BOT_ADMIN_EMAILS=a@x.com,b@x.com
    // Kalau role admin dari Tia sudah digabung, user dengan role 'admin' otomatis bisa masuk
    'email_admin' => array_filter(array_map('trim', explode(',', (string) env('BOT_ADMIN_EMAILS', '')))),
];
