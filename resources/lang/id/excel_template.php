<?php

return [
    // ── Document meta ──────────────────────────────────────────────
    'doc_title'                  => 'Template Import :type Peer – SIPEER UNDIP',
    'doc_subject'                => 'SIPEER Import Template',
    'doc_description'            => 'Template resmi SIPEER Universitas Diponegoro',
    'kop_system_name'            => 'Sistem Informasi Academic & Employer Peer (SIPEER) Universitas Diponegoro',
    'template_export_label'      => 'Data Ekspor :label',
    'template_upload_label'      => 'Template Unggah :label',
    'export_subtitle'            => 'Data hasil export dari SIPEER UNDIP (:date)',
    'template_subtitle'          => 'Gunakan baris header dan dropdown resmi pada template ini',
    'sample_row_note'            => '<- Ini hanyalah baris contoh saja. Silahkan dihapus',
    'logo_description'           => 'Logo Universitas Diponegoro',

    // ── Petunjuk sheet ───────────────────────────────────────────────
    'info_title'                 => 'PETUNJUK PENGISIAN – TEMPLATE SIPEER UNDIP',
    'info_subtitle'              => 'Template: :label | SIPEER UNDIP',
    'section_general'            => 'PANDUAN UMUM',
    'section_validation'         => 'PESAN VALIDASI SAAT IMPORT',
    'section_subject_list'       => 'DAFTAR BROAD & SPECIFIC SUBJECT',

    'rule_active_sheet_label'    => 'Halaman aktif',
    'rule_active_sheet_val'      => "Isi data di sheet 'Template', bukan sheet ini.",
    'rule_data_row_label'        => 'Baris data',
    'rule_data_row_val'          => 'Mulai dari baris ke-7. Baris ke-6 adalah contoh - hapus sebelum upload.',
    'rule_required_col_label'    => 'Kolom wajib (*)',
    'rule_dropdown_label'        => 'Dropdown',
    'rule_dropdown_val_employer' => 'Kolom Peer Type, Fakultas, Title, Country dipilih dari dropdown.',
    'rule_dropdown_val_academic' => 'Kolom Peer Type, Fakultas, Title, Broad Subject, Specific Subject dipilih dari dropdown.',
    'rule_subject_match_label'   => 'Kesesuaian Subject',
    'rule_subject_match_val'     => 'Specific Subject WAJIB sesuai Broad Subject. Sistem akan validasi saat import.',
    'rule_other_cols_label'      => 'Kolom Other (P & Q)',
    'rule_other_cols_val'        => "Jika bidang ilmu tidak ada di dropdown:\n• Kosongkan kolom L (Broad Subject) dan isi kolom P (Broad Subject Other)\n• Kosongkan kolom M (Specific Subject) dan isi kolom Q (Specific Subject Other)",
    'rule_file_format_label'     => 'Format file',
    'rule_file_format_val'       => 'Simpan sebagai .xlsx sebelum upload ke SIPEER.',
    'rule_row_limit_label'       => 'Batas baris',
    'rule_row_limit_val'         => 'Maksimal 500 baris data per file (baris 7-506).',

    'val_ok'                              => '✓ Valid',
    'val_ok_desc'                         => 'Baris siap diimport ke SIPEER.',
    'val_year_invalid'                    => 'Year tidak valid',
    'val_year_invalid_desc'               => 'Kolom Year harus angka 4 digit (2000–2099).',
    'val_first_name_empty'                => 'First Name kosong',
    'val_first_name_empty_desc'           => 'Kolom First Name wajib diisi.',
    'val_position_empty'                  => 'Position kosong',
    'val_position_empty_desc'             => 'Kolom Position wajib diisi.',
    'val_industry_empty'                  => 'Industry kosong',
    'val_industry_empty_desc'             => 'Kolom Industry wajib diisi.',
    'val_company_empty'                   => 'Company kosong',
    'val_company_empty_desc'              => 'Kolom Company wajib diisi.',
    'val_faculty_not_found'               => 'Fakultas tidak ditemukan',
    'val_faculty_not_found_desc'          => "Nama Fakultas tidak cocok dengan master SIPEER.\nSalin persis nama dari dropdown.",
    'val_duplicate'                       => 'Duplikat',
    'val_duplicate_desc'                  => 'Data dengan kombinasi First Name + Last Name + Email yang sama sudah ada di sistem atau muncul lebih dari sekali di file.',
    'val_job_title_empty'                 => 'Job Title kosong',
    'val_job_title_empty_desc'            => 'Kolom Job Title wajib diisi.',
    'val_institution_empty'               => 'Institution kosong',
    'val_institution_empty_desc'          => 'Kolom Institution wajib diisi.',
    'val_broad_subject_not_found'         => 'Broad Subject tidak ditemukan',
    'val_broad_subject_not_found_desc'    => "Nama Broad Subject tidak cocok.\nGunakan dropdown, atau kosongkan L dan isi kolom P.",
    'val_specific_subject_mismatch'       => 'Specific Subject tdk sesuai',
    'val_specific_subject_mismatch_desc'  => "Specific Subject tidak termasuk dalam Broad Subject.\nAtau kosongkan M dan isi kolom Q (Specific Subject Other).",

    // ── Data validation prompts / errors ────────────────────────────
    'required_suffix'            => ' (Wajib)',
    'optional_suffix'            => ' (Opsional)',
    'empty_suffix'                => ' Kosong',
    'required_message_suffix'    => ' wajib diisi.',

    'dv_year_title'               => '📅 Tahun Data (Wajib)',
    'dv_year_prompt'              => "Masukkan tahun data.\nFormat: 4 angka (2000–2099)\nContoh: 2025 atau 2026",
    'dv_year_error_title'         => 'Tahun Tidak Valid',
    'dv_year_error'               => "Harus angka 4 digit antara 2000–2099.\nContoh: 2026",

    'dv_peer_type_title'          => '🎯 Peer Type (Wajib)',
    'dv_peer_type_prompt'         => "Pilih jenis peer dari dropdown:\n• academic  → peer akademik/universitas\n• employer → peer industri/perusahaan",
    'dv_peer_type_error_title'    => 'Peer Type Tidak Valid',
    'dv_peer_type_error'          => "Harus 'academic' atau 'employer'.\nPilih dari dropdown.",

    'dv_faculty_title'            => '🏫 Fakultas Penginput (Wajib)',
    'dv_faculty_prompt'           => "Pilih fakultas/unit yang menginput data.\nHarus salah satu dari 14 unit UNDIP.",
    'dv_faculty_error_title'      => 'Fakultas Tidak Ditemukan',
    'dv_faculty_error'            => "Nama fakultas tidak cocok dengan master data SIPEER.\nPilih dari dropdown yang tersedia.",

    'dv_title_prompt'             => "Gelar atau sapaan.\nPilih dari dropdown atau ketik manual.\nContoh: Prof., Dr., Mr., Ms., Ir.",

    'dv_first_name_title'         => '👤 First Name (Wajib)',
    'dv_first_name_prompt'        => "Nama depan peer.\nWajib diisi, tidak boleh kosong.",
    'dv_first_name_error_title'   => 'First Name Kosong',
    'dv_first_name_error'         => "First Name wajib diisi.\nMinimal 1 karakter.",

    'dv_position_title'           => '💼 Position (Wajib)',
    'dv_position_prompt'          => "Jabatan responden employer.\nPilih dari daftar QS-oriented atau ketik manual.\nContoh: HR Manager, Talent Acquisition Manager, Director",
    'dv_position_error_title'     => 'Position',
    'dv_position_error'           => 'Position belum ada di daftar master, namun data tetap tersimpan.',

    'dv_industry_title'           => '🏭 Industry (Wajib)',
    'dv_industry_prompt'          => "Sektor industri perusahaan.\nPilih dari master Employer Industry atau ketik manual jika belum tersedia.",
    'dv_industry_error_title'     => 'Industry',
    'dv_industry_error'           => 'Industry belum ada di daftar master, namun data tetap tersimpan.',

    'dv_company_title'            => '🏢 Company (Wajib)',
    'dv_company_prompt'           => "Nama perusahaan.\nWajib diisi.\nContoh: PT Pertamina, Shell International, Google Inc.",
    'dv_company_error_title'      => 'Company Kosong',
    'dv_company_error'            => 'Company wajib diisi.',

    'dv_country_employer_prompt'  => "Negara asal perusahaan.\nPilih dari dropdown atau ketik manual.",
    'dv_country_error_title'      => 'Country',
    'dv_country_error'            => 'Negara belum ada di daftar master, namun data tetap tersimpan.',

    'dv_email_employer_prompt'    => "Alamat email kontak.\nJika diisi, gunakan format yang valid.",
    'dv_email_error_title'        => 'Format Email Tidak Valid',
    'dv_email_employer_error'     => "Format email tidak valid.\nContoh: john@company.com",

    'dv_job_title_title'          => '💼 Job Title (Wajib)',
    'dv_job_title_prompt'         => "Jabatan akademik.\nPilih dari master Academic Job Title atau ketik manual jika belum tersedia.",
    'dv_job_title_error_title'    => 'Job Title',
    'dv_job_title_error'          => 'Job Title belum ada di daftar master, namun data tetap tersimpan.',

    'dv_institution_title'        => '🏢 Institution (Wajib)',
    'dv_institution_prompt'       => "Nama institusi/universitas/perusahaan.\nWajib diisi.\nContoh: MIT, Shell International, PT Pertamina",
    'dv_institution_error_title'  => 'Institution Kosong',
    'dv_institution_error'        => 'Institution wajib diisi.',

    'dv_country_academic_prompt'  => "Negara asal institusi.\nPilih dari dropdown atau ketik manual.\nContoh: Indonesia, United States, Japan",
    'dv_country_academic_error'   => "Negara belum ada di daftar master, namun data tetap tersimpan.\nDisarankan pilih dari dropdown untuk konsistensi.",

    'dv_email_academic_prompt'    => "Alamat email kontak.\nJika diisi, gunakan format yang valid.\nContoh: nama@institusi.ac.id",
    'dv_email_academic_error'     => "Format email tidak valid.\nContoh yang benar: john@example.com\n\nKlik OK untuk tetap menyimpan, Cancel untuk koreksi.",

    'dv_broad_subject_title'          => '📚 Broad Subject (Wajib)',
    'dv_broad_subject_prompt'         => "Pilih kategori bidang ilmu utama dari dropdown.\n⚠ Jika tidak ada di daftar → kosongkan kolom ini\n   dan isi kolom P (Broad Subject Other).",
    'dv_broad_subject_error_title'    => 'Broad Subject Tidak Valid',
    'dv_broad_subject_error'          => "Nama tidak cocok dengan dropdown.\nPilih dari list, atau kosongkan dan isi kolom P.",

    'dv_specific_subject_title'       => '🔬 Specific Subject (Wajib)',
    'dv_specific_subject_prompt'      => "Pilih bidang ilmu detail sesuai Broad Subject di L.\n⚠ Jika tidak ada di daftar → kosongkan kolom ini\n   dan isi kolom Q (Specific Subject Other).",
    'dv_specific_subject_error_title' => 'Specific Subject Tidak Valid',
    'dv_specific_subject_error'       => "Nama tidak cocok dropdown. Pilih dari list,\natau kosongkan dan isi kolom Q.",

    'dv_broad_subject_other_title'    => '📝 Broad Subject Other (Opsional)',
    'dv_broad_subject_other_prompt'   => "Isi HANYA jika bidang ilmu tidak ada di dropdown kolom L.\nKosongkan kolom L dan tulis nama bidang ilmu di sini.\nContoh: Machine Learning, Bioteknologi Laut",

    'dv_specific_subject_other_title'  => '📝 Specific Subject Other (Opsional)',
    'dv_specific_subject_other_prompt' => "Isi HANYA jika specific subject tidak ada di dropdown kolom M.\nKosongkan kolom M dan tulis nama specific subject di sini.\nContoh: Deep Learning, Genomics",

    'dv_last_name_msg'            => 'Nama belakang peer.',
    'dv_phone_msg'                => "Nomor telepon beserta kode negara.\nContoh: +62-21-5550100 (Indonesia), +1-617-555-0100 (AS)",
    'dv_notes_msg'                => 'Catatan tambahan.',
    'dv_faculty_contact_msg'      => "Nama kontak person dari fakultas yang menginput data.\nOpsional.",
    'dv_department_msg'           => "Departemen/unit kerja.\nContoh: Dept. of Computer Science",
];
