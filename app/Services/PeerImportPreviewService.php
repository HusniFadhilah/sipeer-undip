<?php

namespace App\Services;

use App\Exceptions\UnreadableImportFileException;
use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Rules\InstitutionalEmail;
use App\Rules\BannedEmailKeyword;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class PeerImportPreviewService
{
    private array $broadMap     = [];   // lower(name) → BroadSubject
    private array $specificMap  = [];   // lower(name) → SpecificSubject
    private array $facultyMap   = [];   // lower(name) → Faculty
    private array $facultyByCode= [];   // lower(code) → Faculty
    private array $validBroads  = [];   // display list for error hints
    private array $requiredMap  = [];
    private array $emailRules = [];
    private ?PeerDuplicateChecker $duplicateChecker = null;
    private array $specByBroad  = [];   // broadId → [lower(name) => SpecificSubject]

    private function loadMasterData(string $peerType): void
    {
        $this->emailRules = [];
        $this->requiredMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($peerType, 'excel')
        );

        foreach (Faculty::all() as $f) {
            $this->facultyMap[strtolower($f->name)] = $f;
            $this->facultyByCode[strtolower($f->code)] = $f;
        }

        foreach (BroadSubject::ofType($peerType)->get() as $bs) {
            $this->broadMap[strtolower($bs->name)] = $bs;
            $this->validBroads[] = $bs->name;
        }

        foreach (SpecificSubject::ofType($peerType)->with('broadSubject')->get() as $ss) {
            $this->specificMap[strtolower($ss->name)] = $ss;
            $this->specByBroad[$ss->broad_subject_id][strtolower($ss->name)] = $ss;
        }
    }

    public function preview(string $storedPath, string $peerType, \App\Models\User $user, int $year): array
    {
        $this->loadMasterData($peerType);

        $fullPath = Storage::disk('local')->path($storedPath);

        $spreadsheet = null;
        $rows = [];
        $headerRowIndex = null;

        try {
            // The preview only needs cell values. Reading drawing and
            // relationship XML as well can make PhpSpreadsheet fail on
            // otherwise usable XLSX files that contain an empty relationship
            // part ("Document is empty"). readDataOnly avoids that code path
            // and is also faster for imports.
            $reader = IOFactory::createReaderForFile($fullPath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($fullPath);
            // Data-only readers may reset the active sheet to the first sheet.
            // Official workbooks put the hidden Lookup sheet first, so locate
            // the data sheet by its headers instead of trusting the active tab.
            foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
                $headerRows = $sheet->rangeToArray(
                    'A1:' . $sheet->getHighestDataColumn() . '10',
                    null, true, true, false
                );
                $headerRowIndex = $this->detectHeaderRowIndex($headerRows);

                if ($headerRowIndex !== null) {
                    $rows = $sheet->toArray(null, true, true, false);
                    break;
                }
            }
        } catch (Throwable $exception) {
            throw new UnreadableImportFileException(
                'The uploaded spreadsheet could not be parsed.',
                0,
                $exception
            );
        } finally {
            $spreadsheet?->disconnectWorksheets();
        }

        if ($headerRowIndex === null) {
            throw new UnreadableImportFileException('No worksheet contains recognized peer import headers.');
        }

        // Normalize header row (case-insensitive, strip *)
        $rawHeaders = array_map(
            fn($h) => $this->normalizeHeader((string) $h),
            (array) $rows[$headerRowIndex]
        );
        $dataRows = array_slice($rows, $headerRowIndex + 1);

        $result = [];
        $validCount = $invalidCount = 0;
        $seenEmails = [];
        $seenIdentities = [];

        foreach ($dataRows as $rowIdx => $row) {
            $excelRow = $headerRowIndex + $rowIdx + 2; // 1-indexed + skip detected header

            // Skip completely empty rows
            if (empty(array_filter(array_map('strval', $row)))) {
                continue;
            }

            // Map header → value
            $mapped = [];
            foreach ($rawHeaders as $idx => $header) {
                $mapped[$header] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
            }

            $errors  = [];
            $warnings = [];
            $data    = [];

            // ── Year ─────────────────────────────────────────
            $yearVal = $mapped['year'] ?? '';
            $data['year'] = (int) $yearVal ?: $year;
            if ($yearVal === '') {
                $this->requireValue($errors, 'year', 'Year', $yearVal);
            } elseif (!preg_match('/^\d{4}$/', $yearVal) || $data['year'] < 2000 || $data['year'] > 2099) {
                $errors[] = "Kolom Year: nilai '{$yearVal}' tidak valid. Harus angka 4 digit (2000–2099).";
            }

            // ── Peer Type ────────────────────────────────────
            $ptRaw = strtolower(trim($mapped['peer type'] ?? $mapped['peer_type'] ?? ''));
            $data['peer_type'] = $peerType;
            if ($ptRaw === '') {
                $this->requireValue($errors, 'peer_type', 'Peer Type', $ptRaw);
            } elseif (!in_array($ptRaw, ['academic', 'employer'])) {
                $errors[] = "Kolom Peer Type: '{$ptRaw}' tidak valid. Harus academic atau employer.";
            } elseif ($ptRaw !== $peerType) {
                $errors[] = "Kolom Peer Type harus '{$peerType}' sesuai template yang diupload.";
            }

            // ── Nama fields ──────────────────────────────────
            $data['title']      = $mapped['title'] ?? '';
            $data['first_name'] = $mapped['first name'] ?? $mapped['first_name'] ?? '';
            $data['last_name']  = $mapped['last name']  ?? $mapped['last_name']  ?? '';

            if (mb_strlen($data['title']) > 255) {
                $errors[] = 'Kolom Title maksimal 255 karakter.';
            }

            $this->requireValue($errors, 'title', 'Title', $data['title']);
            $this->requireValue($errors, 'last_name', 'Last Name', $data['last_name']);
            if (empty($data['first_name'])) {
                $this->requireValue($errors, 'first_name', 'First Name', $data['first_name']);
            }

            $currentPeerType = $data['peer_type'];

            if ($currentPeerType === 'employer') {
                // ── Employer-specific fields ──────────────────
                $data['position'] = $mapped['position'] ?? '';
                $data['industry'] = $mapped['industry'] ?? '';
                $data['company']  = $mapped['company']  ?? '';

                if (empty($data['position'])) {
                    $this->requireValue($errors, 'position', 'Position', $data['position']);
                }
                if (empty($data['industry'])) {
                    $this->requireValue($errors, 'industry', 'Industry', $data['industry']);
                }
                if (empty($data['company'])) {
                    $this->requireValue($errors, 'company', 'Company', $data['company']);
                }

                // "Other" sentinel mirrors the manual-entry form: main column holds
                // the literal "Other", detail moves to the *_other column, main column
                // is nulled so display (position ?? position_other) matches everywhere else.
                $positionOtherRaw = trim($mapped['position other'] ?? $mapped['position_other'] ?? '');
                if (strcasecmp(trim($data['position']), 'other') === 0) {
                    if ($positionOtherRaw === '') {
                        $errors[] = "Kolom Position Other: wajib diisi karena Position diisi 'Other'.";
                    }
                    $data['position_other'] = $positionOtherRaw;
                    $data['position'] = null;
                } else {
                    $data['position_other'] = null;
                }

                $industryOtherRaw = trim($mapped['industry other'] ?? $mapped['industry_other'] ?? '');
                if (strcasecmp(trim($data['industry']), 'other') === 0) {
                    if ($industryOtherRaw === '') {
                        $errors[] = "Kolom Industry Other: wajib diisi karena Industry diisi 'Other'.";
                    }
                    $data['industry_other'] = $industryOtherRaw;
                    $data['industry'] = null;
                } else {
                    $data['industry_other'] = null;
                }

                $data['job_title']              = null;
                $data['job_title_other']        = null;
                $data['department']             = null;
                $data['institution']            = null;
                $data['territory']              = null;
            } else {
                // ── Academic-specific fields ──────────────────
                $data['job_title']  = $mapped['job title']  ?? $mapped['job_title']  ?? '';
                $data['department'] = $mapped['department'] ?? '';
                $data['institution']= $mapped['institution']?? '';

                $this->requireValue($errors, 'department', 'Department', $data['department']);
                if (empty($data['job_title'])) {
                    $this->requireValue($errors, 'job_title', 'Job Title', $data['job_title']);
                }
                if (empty($data['institution'])) {
                    $this->requireValue($errors, 'institution', 'Institution', $data['institution']);
                }

                $jobTitleOtherRaw = trim($mapped['job title other'] ?? $mapped['job_title_other'] ?? '');
                if (strcasecmp(trim($data['job_title']), 'other') === 0) {
                    if ($jobTitleOtherRaw === '') {
                        $errors[] = "Kolom Job Title Other: wajib diisi karena Job Title diisi 'Other'.";
                    }
                    $data['job_title_other'] = $jobTitleOtherRaw;
                    $data['job_title'] = null;
                } else {
                    $data['job_title_other'] = null;
                }

                $data['position']       = null;
                $data['position_other'] = null;
                $data['industry']       = null;
                $data['industry_other'] = null;
                $data['company']        = null;
            }

            // ── Contact fields ───────────────────────────────
            // Support both "Country" and "Country/Territory" headers (from exported files)
            $countryRaw = $mapped['country'] ?? $mapped['country/territory'] ?? '';
            $data['country'] = str_contains($countryRaw, ' / ') ? explode(' / ', $countryRaw, 2)[0] : $countryRaw;
            $data['phone']   = $mapped['phone']   ?? '';
            $data['notes']   = $mapped['notes']   ?? '';
            $emailVal        = $mapped['email']   ?? '';
            $data['email']   = $emailVal;
            $data['faculty_contact_person'] = $mapped['kontak person fakultas'] ?? $mapped['faculty contact person'] ?? $mapped['kontak person'] ?? '';

            if ($currentPeerType === 'academic') {
                $data['territory'] = $mapped['territory'] ?? '';
            }

            $this->requireValue($errors, 'country', 'Country', $data['country']);
            $this->requireValue($errors, 'phone', 'Phone', $data['phone']);
            if ($data['phone'] !== '' && !preg_match('/^\+?[0-9]{5,20}$/', $data['phone'])) {
                if ($this->isRequired('phone')) {
                    $errors[] = "Kolom Phone: format '{$data['phone']}' tidak valid. Gunakan angka saja, boleh diawali '+'.";
                } else {
                    $warnings[] = "Kolom Phone: format '{$data['phone']}' tidak valid (diabaikan saat import).";
                    $data['phone'] = '';
                }
            }
            $this->requireValue($errors, 'notes', 'Notes', $data['notes']);
            $this->requireValue($errors, 'email', 'Email', $emailVal);
            if ($emailVal && !filter_var($emailVal, FILTER_VALIDATE_EMAIL)) {
                if ($this->isRequired('email')) {
                    $errors[] = "Kolom Email: format '{$emailVal}' tidak valid.";
                } else {
                    $warnings[] = "Kolom Email: format '{$emailVal}' tidak valid (diabaikan saat import).";
                }
                $data['email'] = '';
            } elseif ($emailVal) {
                $this->emailRules[$currentPeerType] ??= [
                    new InstitutionalEmail($currentPeerType),
                    new BannedEmailKeyword($currentPeerType),
                ];
                $emailValidator = Validator::make(['email' => $emailVal], ['email' => $this->emailRules[$currentPeerType]]);
                foreach ($emailValidator->errors()->get('email') as $message) {
                    $errors[] = 'Kolom Email: ' . $message;
                }
            }

            // ── Faculty ──────────────────────────────────────
            $facRaw = $mapped['faculty'] ?? $mapped['fakultas'] ?? '';
            $this->requireValue($errors, 'faculty', 'Fakultas', $facRaw);
            if ($user->isFaculty()) {
                if ($facRaw !== '' && !$this->findFaculty($facRaw)) {
                    $errors[] = "Kolom Fakultas: '{$facRaw}' tidak ditemukan dalam master SIPEER. Pastikan nama persis sama.";
                }
                $data['faculty_id'] = $user->faculty_id;
            } else {
                $fac = $this->findFaculty($facRaw);
                if (!$fac && $facRaw !== '') {
                    $errors[] = "Kolom Fakultas: '{$facRaw}' tidak ditemukan dalam master SIPEER. Pastikan nama persis sama.";
                }
                $data['faculty_id'] = $fac?->id;
            }

            $data['source_faculty_id'] = $data['faculty_id'] ?? null;

            // ── Broad Subject ─────────────────────────────
            $broadRaw   = $mapped['broad subject'] ?? $mapped['broad_subject'] ?? '';
            $broadOther = trim($mapped['broad subject other'] ?? $mapped['broad_subject_other'] ?? '');
            $broad      = $broadRaw !== '' ? ($this->broadMap[strtolower($broadRaw)] ?? null) : null;

            if ($broadOther !== '') {
                $data['broad_subject_id']    = null;
                $data['broad_subject_other'] = $broadOther;
            } elseif ($broad) {
                $data['broad_subject_id']    = $broad->id;
                $data['broad_subject_other'] = null;
            } elseif ($broadRaw !== '') {
                $errors[] = "Kolom Broad Subject: '{$broadRaw}' tidak dikenali. Pilihan valid: " . implode(', ', $this->validBroads) . ". Atau kosongkan dan isi kolom Broad Subject Other.";
            } else {
                $this->requireValue($errors, 'broad_subject', 'Broad Subject', $broadRaw);
            }

            // ── Specific Subject ──────────────────────────
            $specRaw   = $mapped['specific subject'] ?? $mapped['specific_subject'] ?? '';
            $specOther = trim($mapped['specific subject other'] ?? $mapped['specific_subject_other'] ?? '');
            $specific  = $specRaw !== '' ? ($this->specificMap[strtolower($specRaw)] ?? null) : null;

            if (isset($data['broad_subject_other']) && $data['broad_subject_other'] !== null) {
                $data['specific_subject_id']    = null;
                $data['specific_subject_other'] = $specOther !== '' ? $specOther : $specRaw;
                if ($data['specific_subject_other'] === '') {
                    $this->requireValue($errors, 'specific_subject', 'Specific Subject Other', '');
                }
            } elseif ($specOther !== '') {
                $data['specific_subject_id']    = null;
                $data['specific_subject_other'] = $specOther;
            } elseif ($specific) {
                $data['specific_subject_id']    = $specific->id;
                $data['specific_subject_other'] = null;
                if (isset($data['broad_subject_id']) && $specific->broad_subject_id !== $data['broad_subject_id']) {
                    $validForBroad = array_map(
                        fn($ss) => $ss->name,
                        array_values($this->specByBroad[$data['broad_subject_id']] ?? [])
                    );
                    $sample = implode(', ', array_slice($validForBroad, 0, 5));
                    $errors[] = "Kolom Specific Subject: '{$specRaw}' tidak termasuk dalam '{$broad->name}'.\nContoh valid: {$sample}...";
                }
            } elseif ($specRaw !== '') {
                $errors[] = "Kolom Specific Subject: '{$specRaw}' tidak dikenali. Pilih dari daftar dropdown atau kosongkan dan isi kolom Specific Subject Other.";
            } else {
                $this->requireValue($errors, 'specific_subject', 'Specific Subject', $specRaw);
            }

            // ── Full name ────────────────────────────────────
            $parts = array_filter([$data['title'], $data['first_name'], $data['last_name']]);
            $data['full_name'] = implode(' ', $parts);

            // ── Duplicate check ──────────────────────────────
            if (empty($errors)) {
                $identityKey = $this->peerIdentityKey($data);

                $identityConflict = $identityKey !== null
                    ? $this->findConflictingBatchEntry($seenIdentities[$identityKey] ?? [], (int) $data['year'])
                    : null;
                if ($identityConflict !== null) {
                    $errors[] = __('peer.duplicate_identity_file', [
                        'type' => __('peer.' . $data['peer_type'] . '_peer'),
                        'name' => $this->peerIdentityName($data),
                        'email' => $data['email'],
                        'row' => $identityConflict['row'],
                    ]);
                }

                if ($identityKey !== null) {
                    $seenIdentities[$identityKey][] = [
                        'row' => $excelRow,
                        'year' => (int) $data['year'],
                    ];
                }

                $emailKey = $this->peerEmailKey($data);
                $emailConflict = $emailKey !== null
                    ? $this->findConflictingBatchEntry($seenEmails[$emailKey] ?? [], (int) $data['year'])
                    : null;
                if ($emailConflict !== null) {
                    $errors[] = __('peer.duplicate_email_row', [
                        'email' => $data['email'],
                    ]);
                }

                if ($emailKey !== null) {
                    $seenEmails[$emailKey][] = [
                        'row' => $excelRow,
                        'year' => (int) $data['year'],
                    ];
                }

                $existingEmailConflict = $this->existingPeerEmailExists($data);
                if ($existingEmailConflict) {
                    $errors[] = __('peer.duplicate_email', [
                        'type' => __('peer.' . $existingEmailConflict->peer_type . '_peer'),
                        'email' => $data['email'],
                    ]);
                }

                $existingIdentityConflict = $this->existingPeerIdentityExists($data);
                if ($existingIdentityConflict) {
                    $errors[] = __('peer.duplicate_identity_import', [
                        'type' => __('peer.' . $existingIdentityConflict->peer_type . '_peer'),
                        'name' => $this->peerIdentityName($data),
                        'email' => $data['email'],
                    ]);
                }
            }

            $isValid = empty($errors);

            if ($isValid) $validCount++;
            else          $invalidCount++;

            $result[] = [
                'row'      => $excelRow,
                'valid'    => $isValid,
                'errors'   => $errors,
                'warnings' => $warnings,
                'data'     => $data,
                'raw'      => $mapped,
            ];
        }

        return [
            'rows'    => $result,
            'total'   => count($result),
            'valid'   => $validCount,
            'invalid' => $invalidCount,
        ];
    }

    private function existingPeerIdentityExists(array $data): ?PeerRecord
    {
        if ($this->peerIdentityKey($data) === null) {
            return null;
        }

        return $this->duplicateChecker()->findConflictingIdentity(
            $data['peer_type'],
            $data['first_name'] ?? '',
            $data['last_name'] ?? null,
            $data['email'] ?? '',
            isset($data['year']) ? (int) $data['year'] : null
        );
    }

    private function existingPeerEmailExists(array $data): ?PeerRecord
    {
        if ($this->peerEmailKey($data) === null) {
            return null;
        }

        return $this->duplicateChecker()->findConflictingEmail(
            $data['peer_type'],
            $data['email'] ?? '',
            isset($data['year']) ? (int) $data['year'] : null
        );
    }

    private function peerEmailKey(array $data): ?string
    {
        if (!$this->duplicateChecker()->isEnabled()
            || $this->normalizeIdentityPart($data['email'] ?? '') === '') {
            return null;
        }

        return implode('|', [
            $this->normalizeIdentityPart($data['peer_type'] ?? ''),
            $this->normalizeIdentityPart($data['email'] ?? ''),
        ]);
    }

    private function findConflictingBatchEntry(array $entries, ?int $year): ?array
    {
        $checker = $this->duplicateChecker();
        foreach ($entries as $entry) {
            if ($checker->conflictsWithinYears($year, $entry['year'] ?? null)) {
                return $entry;
            }
        }

        return null;
    }

    private function duplicateChecker(): PeerDuplicateChecker
    {
        return $this->duplicateChecker ??= app(PeerDuplicateChecker::class);
    }

    private function peerIdentityKey(array $data): ?string
    {
        if (!$this->duplicateChecker()->isEnabled()
            || $this->normalizeIdentityPart($data['first_name'] ?? '') === ''
            || $this->normalizeIdentityPart($data['email'] ?? '') === '') {
            return null;
        }

        return implode('|', [
            $this->normalizeIdentityPart($data['peer_type'] ?? ''),
            $this->normalizeIdentityPart($data['first_name'] ?? ''),
            $this->normalizeIdentityPart($data['last_name'] ?? ''),
            $this->normalizeIdentityPart($data['email'] ?? ''),
        ]);
    }

    private function peerIdentityName(array $data): string
    {
        return trim(implode(' ', array_filter([
            trim((string) ($data['first_name'] ?? '')),
            trim((string) ($data['last_name'] ?? '')),
        ], fn($value) => $value !== '')));
    }

    private function normalizeIdentityPart(?string $value): string
    {
        return mb_strtolower(trim((string) $value));
    }

    private function findFaculty(string $name): ?Faculty
    {
        if ($name === '') return null;
        $key = strtolower($name);
        return $this->facultyMap[$key] ?? $this->facultyByCode[$key] ?? null;
    }

    private function detectHeaderRowIndex(array $rows): ?int
    {
        $academicSignals = ['year', 'peer type', 'first name', 'institution', 'broad subject'];
        $employerSignals = ['year', 'peer type', 'first name', 'position', 'company'];
        $maxScanRows = min(10, count($rows));

        for ($i = 0; $i < $maxScanRows; $i++) {
            $headers = array_map(
                fn($h) => $this->normalizeHeader((string) $h),
                (array) $rows[$i]
            );

            $academicScore = 0;
            foreach ($academicSignals as $signal) {
                if (in_array($signal, $headers, true)) $academicScore++;
            }

            $employerScore = 0;
            foreach ($employerSignals as $signal) {
                if (in_array($signal, $headers, true)) $employerScore++;
            }

            if ($academicScore >= 4 || $employerScore >= 4) {
                return $i;
            }
        }

        return null;
    }

    // Excel template headers follow the app locale (see ExcelTemplateService), so an
    // uploaded file's headers may be in English or Indonesian regardless of which
    // locale generated the download. This aliases the Indonesian labels back to the
    // canonical English keys the rest of this class matches against.
    private const HEADER_ALIASES = [
        'tahun'                   => 'year',
        'jenis peer'              => 'peer type',
        'gelar'                   => 'title',
        'nama depan'              => 'first name',
        'nama belakang'           => 'last name',
        'jabatan'                 => 'job title',
        'departemen'              => 'department',
        'institusi'               => 'institution',
        'posisi'                  => 'position',
        'industri'                => 'industry',
        'perusahaan'              => 'company',
        'negara'                  => 'country',
        'nomor telepon'           => 'phone',
        'bidang umum'             => 'broad subject',
        'bidang spesifik'         => 'specific subject',
        'catatan'                 => 'notes',
        'bidang umum lainnya'     => 'broad subject other',
        'bidang spesifik lainnya' => 'specific subject other',
        'posisi lainnya'          => 'position other',
        'industri lainnya'        => 'industry other',
        'jabatan lainnya'         => 'job title other',
    ];

    private function normalizeHeader(string $header): string
    {
        $normalized = strtolower(trim(str_replace(['*', '(optional)', '(opsional)'], '', $header)));

        return self::HEADER_ALIASES[$normalized] ?? $normalized;
    }

    private function isRequired(string $key): bool
    {
        return (bool) ($this->requiredMap[$key] ?? true);
    }

    private function requireValue(array &$errors, string $key, string $label, string $value): void
    {
        if ($this->isRequired($key) && trim($value) === '') {
            $errors[] = "Kolom {$label}: wajib diisi, tidak boleh kosong.";
        }
    }
}
