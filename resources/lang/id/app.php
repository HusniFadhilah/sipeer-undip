<?php

return [

    // ── Layout / Navigation ──────────────────────────────────────────
    'dashboard'             => 'Dashboard',
    'my_profile'            => 'Profil Saya',
    'change_password'       => 'Ubah Password',
    'logout'                => 'Keluar',
    'sidebar_subtitle'      => "Sistem Informasi\nAcademic & Employer Peer",
    'footer_copyright'      => '© :year SIPEER Universitas Diponegoro - Direktorat Reputasi, Kemitraan, dan Konektivitas Global (DRKKG)',

    // Section labels
    'section_data_peer'     => 'Data Peer',
    'section_reports'       => 'Laporan',
    'section_master_data'   => 'Master Data',

    // Sidebar items
    'nav_academic_peer'     => 'Academic Peer',
    'nav_employer_peer'     => 'Employer Peer',
    'nav_reporting'         => 'Pelaporan & Ekspor',
    'nav_newsletter'        => 'Newsletter Email',
    'nav_faculty'           => 'Fakultas',
    'nav_users'             => 'Pengguna',
    'nav_subject'           => 'Bidang',
    'nav_broad_subject'     => 'Bidang Umum',
    'nav_specific_subject'  => 'Bidang Spesifik',
    'nav_region'            => 'Wilayah',
    'nav_country'           => 'Negara',
    'nav_territory'         => 'Teritori',
    'nav_peer_reference'    => 'Referensi Peer',
    'nav_academic_job_title'=> 'Academic Job Title',
    'nav_employer_industry' => 'Employer Industry',
    'nav_employer_position' => 'Employer Position',
    'nav_settings'          => 'Pengaturan',
    'nav_download_area'     => 'Area Download',
    'nav_global_downloads'  => 'File Global',
    'section_downloads'     => 'Downloads',
    'nav_audit_log'         => 'Audit Log',
    'nav_import_settings'   => 'Pengaturan Impor',
    'nav_survey_links'      => 'Link Survey',
    'nav_collection_targets' => 'Target Pengumpulan',
    'nav_reset_data'        => 'Reset Data',

    // Topbar / user dropdown
    'validation_failed'     => 'Validasi Gagal',

    // Buttons
    'btn_save'              => 'Simpan',
    'btn_add'               => 'Tambah',
    'btn_edit'              => 'Edit',
    'btn_delete'            => 'Hapus',
    'btn_cancel'            => 'Batal',
    'btn_back'              => 'Kembali',
    'btn_confirm'           => 'Konfirmasi',
    'btn_yes_delete'        => 'Ya, hapus',
    'btn_yes_continue'      => 'Ya, lanjutkan',
    'btn_submit'            => 'Kirim',
    'btn_export'            => 'Ekspor',
    'btn_export_excel'      => 'Ekspor Excel',
    'btn_export_pdf'        => 'Ekspor PDF',
    'btn_upload'            => 'Unggah',
    'btn_import'            => 'Impor',
    'btn_download_template' => 'Unduh Templat',
    'btn_draft'             => 'Simpan Draft',
    'btn_submit_data'       => 'Kirim Data',
    'btn_filter'            => 'Filter',
    'btn_search'            => 'Cari',
    'btn_reset'             => 'Reset',
    'btn_close'             => 'Tutup',
    'btn_activate'          => 'Aktifkan',
    'btn_deactivate'        => 'Nonaktifkan',
    'btn_add_more'          => 'Tambah File Lain',
    'current_file'          => 'File saat ini',

    // Confirm dialogs
    'confirm_delete_title'  => 'Konfirmasi Hapus',
    'confirm_delete_text'   => 'Item ini akan dihapus permanen.',
    'confirm_title'         => 'Konfirmasi',
    'confirm_text'          => 'Apakah Anda yakin?',

    // Status labels (user-facing)
    'status_draft'          => 'Draft',
    'status_submitted'      => 'Dikirim',
    'status_need_revision'  => 'Perlu Revisi',
    'status_validated'      => 'Tervalidasi',
    'status_locked'         => 'Terkunci',

    // Select2 placeholders
    'select_placeholder'    => 'Pilih data',
    'select_country'        => 'Ketik atau pilih negara',
    'select_territory'      => 'Ketik atau pilih wilayah',

    // Active / inactive
    'active'                => 'Aktif',
    'inactive'              => 'Tidak Aktif',

    // General errors
    'error_home'            => 'Kembali ke Beranda',
    'error_back'            => 'Halaman Sebelumnya',
    'error_contact'         => 'Jika masalah berlanjut, hubungi',
    'error_system'          => 'Yakin ini kesalahan sistem? Laporkan ke',
    'error_more_access'     => 'Perlu akses lebih lanjut? Hubungi administrator di',
    'to_dashboard'          => 'Ke Dashboard',
    'error_home_short'      => 'Beranda',
    'error_reload'          => 'Muat Ulang',
    'error_reload_page'     => 'Muat Ulang Halaman',
    'error_retry'           => 'Coba Lagi',
    'error_login'           => 'Login ke SIPEER',
    'error_relogin'         => 'Login Ulang',

    // Error page titles and messages
    'err_404_title'         => 'Halaman Tidak Ditemukan',
    'err_404_msg'           => 'Maaf, halaman yang Anda cari tidak dapat ditemukan. Halaman mungkin telah dipindahkan, dihapus, atau URL yang Anda masukkan salah.',
    'err_403_title'         => 'Akses Ditolak',
    'err_403_default_msg'   => 'Anda tidak memiliki izin untuk mengakses halaman ini. Hubungi administrator jika Anda merasa ini adalah kesalahan.',
    'err_401_title'         => 'Autentikasi Diperlukan',
    'err_401_msg'           => 'Anda perlu login terlebih dahulu untuk mengakses halaman ini. Silakan masuk menggunakan akun SIPEER yang terdaftar.',
    'err_419_title'         => 'Sesi Telah Berakhir',
    'err_419_msg'           => 'Token sesi Anda telah kedaluwarsa. Hal ini biasanya terjadi karena halaman dibiarkan terlalu lama tidak aktif. Silakan muat ulang dan coba lagi.',
    'err_429_title'         => 'Terlalu Banyak Permintaan',
    'err_429_msg'           => 'Anda telah melakukan terlalu banyak permintaan dalam waktu singkat. Mohon tunggu sebentar sebelum mencoba lagi untuk menjaga keamanan sistem.',
    'err_500_title'         => 'Terjadi Kesalahan Server',
    'err_500_msg'           => 'Maaf, terjadi kesalahan pada server kami. Tim teknis sedang diberitahu dan bekerja untuk memperbaiki masalah ini. Silakan coba beberapa saat lagi.',
    'err_503_title'         => 'Layanan Sedang Tidak Tersedia',
    'err_503_default_msg'   => 'SIPEER sedang dalam pemeliharaan terjadwal atau mengalami gangguan sementara. Kami sedang bekerja untuk mengembalikan layanan secepat mungkin.',

    // Language switcher
    'lang_id'               => 'ID',
    'lang_en'               => 'EN',

    // Bulk actions / confirmations
    'confirm_bulk_delete_title' => 'Konfirmasi Hapus Massal',
    'btn_yes_delete_all'        => 'Ya, hapus semua',
    'action_irreversible'       => 'Tindakan ini tidak dapat dibatalkan.',
    'records_found'             => 'data ditemukan',
    'btn_change_status'         => 'Ubah Status',
    'btn_cancel_selection'      => 'Batalkan',
    'btn_add_data'              => 'Tambah Data',
    'btn_save_changes'          => 'Simpan Perubahan',
    'btn_save_data'             => 'Simpan Data',
    'btn_upload_preview'        => 'Unggah & Pratinjau',
    'lbl_faculty'               => 'Fakultas',
    'lbl_back'                  => '← Kembali',

    // Dashboard
    'hello'                 => 'Halo,',
    'data_for_year'         => 'data tahun',
    'add_peer'              => 'Tambah Peer',
    'status_by_type'        => 'Status per Tipe Peer',
    'peer_composition'      => 'Komposisi Peer',
    'col_name'              => 'Nama',
    'col_type'              => 'Tipe',
    'col_institution'       => 'Institusi',
    'col_status'            => 'Status',
    'btn_view'              => 'Lihat',
    'no_data_year'          => 'Belum ada data untuk tahun :year.',

    // DataTables locale strings
    'dt_loading'            => 'Memuat...',
    'dt_paginate_first'     => 'Pertama',
    'dt_paginate_last'      => 'Terakhir',
    'dt_paginate_next'      => 'Berikutnya',
    'dt_paginate_previous'  => 'Sebelumnya',
    'dt_search'             => 'Cari:',
    'dt_zero_records'       => 'Data tidak ditemukan.',

    // Multi-row form
    'errors_title'          => 'Terdapat kesalahan:',
    'row_count_label'       => 'Jumlah baris:',
    'max_50'                => 'Maks. 50',
    'row_label'             => 'Baris',
    'copy_hint'             => 'Klik salin↓ di samping label untuk menyalin nilai ke semua baris',
    'copy_to_all_title'     => 'Salin ke semua baris',
    'copy_text'             => 'salin↓',

    // Misc
    'year'                  => 'Tahun',
    'status'                => 'Status',
    'actions'               => 'Aksi',
    'no_data'               => 'Belum ada data.',
    'showing'               => 'Menampilkan',
    'of'                    => 'dari',
    'data'                  => 'data',
    'all_countries'             => 'Semua Negara',
    'all_territories'           => 'Semua Wilayah',
    'items_selected_suffix'     => 'data dipilih',
    'search_name_inst'          => 'Cari nama, institusi...',
    'select'                    => 'Pilih',
];
