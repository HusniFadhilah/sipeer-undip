<?php

return [
    'title' => 'Akun Pengirim Newsletter', 'manage' => 'Kelola akun pengirim',
    'account' => 'Akun pengirim', 'automatic' => 'Otomatis sesuai jenis penerima',
    'add' => 'Tambah akun', 'edit' => 'Ubah akun', 'save' => 'Simpan akun', 'saved' => 'Akun pengirim berhasil disimpan.',
    'description' => 'Simpan akun email yang telah diizinkan mengirim newsletter. Akun aktif dapat dipilih saat menulis newsletter.',
    'permission' => 'Alamat pengirim harus merupakan mailbox atau alamat yang diizinkan oleh penyedia email. Menyimpan akun tidak menjamin login SMTP diterima.',
    'empty' => 'Belum ada akun tersimpan. Konfigurasi pengirim yang sudah ada tetap digunakan untuk pilihan otomatis.',
    'active' => 'Aktif', 'inactive' => 'Nonaktif', 'default' => 'Bawaan',
    'default_academic' => 'Jadikan bawaan Academic Peer', 'default_employer' => 'Jadikan bawaan Employer Peer',
    'inactive_default' => 'Aktifkan akun sebelum menjadikannya pengirim bawaan.',
    'password_hint' => 'Password disimpan terenkripsi dan tidak ditampilkan kembali. Saat mengubah akun, kosongkan untuk mempertahankan password lama.',
    'fields' => ['label' => 'Nama akun', 'from_address' => 'Alamat email pengirim', 'from_name' => 'Nama pengirim',
        'host' => 'Server SMTP', 'port' => 'Port SMTP', 'encryption' => 'Keamanan koneksi', 'username' => 'Username SMTP', 'password' => 'Password SMTP'],
];
