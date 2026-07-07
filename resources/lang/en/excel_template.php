<?php

return [
    // ── Document meta ──────────────────────────────────────────────
    'doc_title'                  => 'Import Template :type Peer – SIPEER UNDIP',
    'doc_subject'                => 'SIPEER Import Template',
    'doc_description'            => 'Official SIPEER Universitas Diponegoro template',
    'kop_system_name'            => 'Academic & Employer Peer Information System (SIPEER) Universitas Diponegoro',
    'template_export_label'      => 'Export Data :label',
    'template_upload_label'      => 'Upload Template :label',
    'export_subtitle'            => 'Data exported from SIPEER UNDIP (:date)',
    'template_subtitle'          => 'Use the official header row and dropdowns provided in this template',
    'sample_row_note'            => '<- This is just a sample row. Please delete it',
    'logo_description'           => 'Universitas Diponegoro Logo',

    // ── Petunjuk sheet ───────────────────────────────────────────────
    'info_title'                 => 'FILLING INSTRUCTIONS – SIPEER UNDIP TEMPLATE',
    'info_subtitle'              => 'Template: :label | SIPEER UNDIP',
    'section_general'            => 'GENERAL GUIDE',
    'section_validation'         => 'VALIDATION MESSAGES DURING IMPORT',
    'section_subject_list'       => 'BROAD & SPECIFIC SUBJECT LIST',

    'rule_active_sheet_label'    => 'Active sheet',
    'rule_active_sheet_val'      => "Fill in data on the 'Template' sheet, not this one.",
    'rule_data_row_label'        => 'Data row',
    'rule_data_row_val'          => 'Starts at row 7. Row 6 is a sample — delete it before uploading.',
    'rule_required_col_label'    => 'Required columns (*)',
    'rule_dropdown_label'        => 'Dropdown',
    'rule_dropdown_val_employer' => 'The Peer Type, Faculty, Title, and Country columns are selected from a dropdown.',
    'rule_dropdown_val_academic' => 'The Peer Type, Faculty, Title, Broad Subject, and Specific Subject columns are selected from a dropdown.',
    'rule_subject_match_label'   => 'Subject Consistency',
    'rule_subject_match_val'     => 'Specific Subject MUST match the selected Broad Subject. The system validates this during import.',
    'rule_other_cols_label'      => 'Other Columns (P & Q)',
    'rule_other_cols_val'        => "If the field of study is not in the dropdown:\n• Leave column L (Broad Subject) blank and fill in column P (Broad Subject Other)\n• Leave column M (Specific Subject) blank and fill in column Q (Specific Subject Other)",
    'rule_file_format_label'     => 'File format',
    'rule_file_format_val'       => 'Save as .xlsx before uploading to SIPEER.',
    'rule_row_limit_label'       => 'Row limit',
    'rule_row_limit_val'         => 'Maximum of 500 data rows per file (rows 7–506).',

    'val_ok'                              => '✓ Valid',
    'val_ok_desc'                         => 'Row is ready to be imported into SIPEER.',
    'val_year_invalid'                    => 'Invalid Year',
    'val_year_invalid_desc'               => 'The Year column must be a 4-digit number (2000–2099).',
    'val_first_name_empty'                => 'First Name is empty',
    'val_first_name_empty_desc'           => 'The First Name column is required.',
    'val_position_empty'                  => 'Position is empty',
    'val_position_empty_desc'             => 'The Position column is required.',
    'val_industry_empty'                  => 'Industry is empty',
    'val_industry_empty_desc'             => 'The Industry column is required.',
    'val_company_empty'                   => 'Company is empty',
    'val_company_empty_desc'              => 'The Company column is required.',
    'val_faculty_not_found'               => 'Faculty not found',
    'val_faculty_not_found_desc'          => "The Faculty name does not match SIPEER master data.\nCopy the name exactly from the dropdown.",
    'val_duplicate'                       => 'Duplicate',
    'val_duplicate_desc'                  => 'A record with the same First Name + Last Name + Email combination already exists in the system or appears more than once in the file.',
    'val_job_title_empty'                 => 'Job Title is empty',
    'val_job_title_empty_desc'            => 'The Job Title column is required.',
    'val_institution_empty'               => 'Institution is empty',
    'val_institution_empty_desc'          => 'The Institution column is required.',
    'val_broad_subject_not_found'         => 'Broad Subject not found',
    'val_broad_subject_not_found_desc'    => "The Broad Subject name does not match.\nUse the dropdown, or leave L blank and fill in column P.",
    'val_specific_subject_mismatch'       => 'Specific Subject mismatch',
    'val_specific_subject_mismatch_desc'  => "The Specific Subject is not part of the selected Broad Subject.\nOr leave M blank and fill in column Q (Specific Subject Other).",

    // ── Data validation prompts / errors ────────────────────────────
    'required_suffix'            => ' (Required)',
    'optional_suffix'            => ' (Optional)',
    'empty_suffix'                => ' Empty',
    'required_message_suffix'    => ' is required.',

    'dv_year_title'               => '📅 Data Year (Required)',
    'dv_year_prompt'              => "Enter the data year.\nFormat: 4 digits (2000–2099)\nExample: 2025 or 2026",
    'dv_year_error_title'         => 'Invalid Year',
    'dv_year_error'               => "Must be a 4-digit number between 2000–2099.\nExample: 2026",

    'dv_peer_type_title'          => '🎯 Peer Type (Required)',
    'dv_peer_type_prompt'         => "Select the peer type from the dropdown:\n• academic → academic/university peer\n• employer → industry/company peer",
    'dv_peer_type_error_title'    => 'Invalid Peer Type',
    'dv_peer_type_error'          => "Must be 'academic' or 'employer'.\nSelect from the dropdown.",

    'dv_faculty_title'            => '🏫 Submitting Faculty (Required)',
    'dv_faculty_prompt'           => "Select the faculty/unit submitting the data.\nMust be one of UNDIP's 14 units.",
    'dv_faculty_error_title'      => 'Faculty Not Found',
    'dv_faculty_error'            => "The faculty name does not match SIPEER master data.\nSelect from the available dropdown.",

    'dv_title_prompt'             => "Title or honorific.\nSelect from the dropdown or type manually.\nExample: Prof., Dr., Mr., Ms., Ir.",

    'dv_first_name_title'         => '👤 First Name (Required)',
    'dv_first_name_prompt'        => "Peer's first name.\nRequired, cannot be blank.",
    'dv_first_name_error_title'   => 'First Name Empty',
    'dv_first_name_error'         => "First Name is required.\nAt least 1 character.",

    'dv_position_title'           => '💼 Position (Required)',
    'dv_position_prompt'          => "The employer respondent's position.\nSelect from the QS-oriented list or type manually.\nExample: HR Manager, Talent Acquisition Manager, Director",
    'dv_position_error_title'     => 'Position',
    'dv_position_error'           => 'Position is not in the master list yet, but the data will still be saved.',

    'dv_industry_title'           => '🏭 Industry (Required)',
    'dv_industry_prompt'          => "The company's industry sector.\nSelect from the Employer Industry master list or type manually if not yet available.",
    'dv_industry_error_title'     => 'Industry',
    'dv_industry_error'           => 'Industry is not in the master list yet, but the data will still be saved.',

    'dv_company_title'            => '🏢 Company (Required)',
    'dv_company_prompt'           => "Company name.\nRequired.\nExample: PT Pertamina, Shell International, Google Inc.",
    'dv_company_error_title'      => 'Company Empty',
    'dv_company_error'            => 'Company is required.',

    'dv_country_employer_prompt'  => "The company's country of origin.\nSelect from the dropdown or type manually.",
    'dv_country_error_title'      => 'Country',
    'dv_country_error'            => 'Country is not in the master list yet, but the data will still be saved.',

    'dv_email_employer_prompt'    => "Contact email address.\nIf filled in, use a valid format.",
    'dv_email_error_title'        => 'Invalid Email Format',
    'dv_email_employer_error'     => "Invalid email format.\nExample: john@company.com",

    'dv_job_title_title'          => '💼 Job Title (Required)',
    'dv_job_title_prompt'         => "Academic position/title.\nSelect from the Academic Job Title master list or type manually if not yet available.",
    'dv_job_title_error_title'    => 'Job Title',
    'dv_job_title_error'          => 'Job Title is not in the master list yet, but the data will still be saved.',

    'dv_institution_title'        => '🏢 Institution (Required)',
    'dv_institution_prompt'       => "Name of the institution/university/company.\nRequired.\nExample: MIT, Shell International, PT Pertamina",
    'dv_institution_error_title'  => 'Institution Empty',
    'dv_institution_error'        => 'Institution is required.',

    'dv_country_academic_prompt'  => "The institution's country of origin.\nSelect from the dropdown or type manually.\nExample: Indonesia, United States, Japan",
    'dv_country_academic_error'   => "Country is not in the master list yet, but the data will still be saved.\nSelecting from the dropdown is recommended for consistency.",

    'dv_email_academic_prompt'    => "Contact email address.\nIf filled in, use a valid format.\nExample: name@institution.ac.id",
    'dv_email_academic_error'     => "Invalid email format.\nCorrect example: john@example.com\n\nClick OK to save anyway, Cancel to correct it.",

    'dv_broad_subject_title'          => '📚 Broad Subject (Required)',
    'dv_broad_subject_prompt'         => "Select the main field of study category from the dropdown.\n⚠ If it is not in the list → leave this column blank\n   and fill in column P (Broad Subject Other).",
    'dv_broad_subject_error_title'    => 'Invalid Broad Subject',
    'dv_broad_subject_error'          => "Name does not match the dropdown.\nSelect from the list, or leave blank and fill in column P.",

    'dv_specific_subject_title'       => '🔬 Specific Subject (Required)',
    'dv_specific_subject_prompt'      => "Select the detailed field of study matching the Broad Subject in column L.\n⚠ If it is not in the list → leave this column blank\n   and fill in column Q (Specific Subject Other).",
    'dv_specific_subject_error_title' => 'Invalid Specific Subject',
    'dv_specific_subject_error'       => "Name does not match the dropdown. Select from the list,\nor leave blank and fill in column Q.",

    'dv_broad_subject_other_title'    => '📝 Broad Subject Other (Optional)',
    'dv_broad_subject_other_prompt'   => "Fill in ONLY if the field of study is not in the column L dropdown.\nLeave column L blank and type the field of study name here.\nExample: Machine Learning, Marine Biotechnology",

    'dv_specific_subject_other_title'  => '📝 Specific Subject Other (Optional)',
    'dv_specific_subject_other_prompt' => "Fill in ONLY if the specific subject is not in the column M dropdown.\nLeave column M blank and type the specific subject name here.\nExample: Deep Learning, Genomics",

    'dv_last_name_msg'            => "Peer's last name.",
    'dv_phone_msg'                => "Phone number including country code.\nExample: +62-21-5550100 (Indonesia), +1-617-555-0100 (US)",
    'dv_notes_msg'                => 'Additional notes.',
    'dv_faculty_contact_msg'      => "Name of the contact person from the submitting faculty.\nOptional.",
    'dv_department_msg'           => "Department/work unit.\nExample: Dept. of Computer Science",
];
