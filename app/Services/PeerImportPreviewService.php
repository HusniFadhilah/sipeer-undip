<?php

namespace App\Services;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PeerImportPreviewService
{
    private array $broadMap     = [];   // lower(name) → BroadSubject
    private array $specificMap  = [];   // lower(name) → SpecificSubject
    private array $facultyMap   = [];   // lower(name) → Faculty
    private array $facultyByCode= [];   // lower(code) → Faculty
    private array $validBroads  = [];   // display list for error hints
    private array $requiredMap  = [];
    private array $specByBroad  = [];   // broadId → [lower(name) => SpecificSubject]

    private function loadMasterData(): void
    {
        $this->requiredMap = ImportColumnSetting::requiredMap();

        foreach (Faculty::all() as $f) {
            $this->facultyMap[strtolower($f->name)] = $f;
            $this->facultyByCode[strtolower($f->code)] = $f;
        }

        foreach (BroadSubject::all() as $bs) {
            $this->broadMap[strtolower($bs->name)] = $bs;
            $this->validBroads[] = $bs->name;
        }

        foreach (SpecificSubject::with('broadSubject')->get() as $ss) {
            $this->specificMap[strtolower($ss->name)] = $ss;
            $this->specByBroad[$ss->broad_subject_id][strtolower($ss->name)] = $ss;
        }
    }

    public function preview(string $storedPath, string $peerType, \App\Models\User $user, int $year): array
    {
        $this->loadMasterData();

        $fullPath   = Storage::disk('local')->path($storedPath);
        $spreadsheet = IOFactory::load($fullPath);
        $sheet      = $spreadsheet->getActiveSheet();
        $rows       = $sheet->toArray(null, true, true, false);

        if (empty($rows)) {
            return ['rows' => [], 'total' => 0, 'valid' => 0, 'invalid' => 0];
        }

        $headerRowIndex = $this->detectHeaderRowIndex($rows);

        if ($headerRowIndex === null) {
            return ['rows' => [], 'total' => 0, 'valid' => 0, 'invalid' => 0];
        }

        // Normalize header row (case-insensitive, strip *)
        $rawHeaders = array_map(
            fn($h) => $this->normalizeHeader((string) $h),
            (array) $rows[$headerRowIndex]
        );
        $dataRows = array_slice($rows, $headerRowIndex + 1);

        $result = [];
        $validCount = $invalidCount = 0;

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
            $ptRaw = strtolower($mapped['peer type'] ?? $mapped['peer_type'] ?? '');
            $data['peer_type'] = in_array($ptRaw, ['academic', 'employer']) ? $ptRaw : $peerType;
            if ($ptRaw === '') {
                $this->requireValue($errors, 'peer_type', 'Peer Type', $ptRaw);
            } elseif (!in_array($ptRaw, ['academic', 'employer'])) {
                $errors[] = "Kolom Peer Type: '{$ptRaw}' tidak valid. Harus academic atau employer.";
            }

            // ── Nama fields ──────────────────────────────────
            $data['title']      = $mapped['title'] ?? '';
            $data['first_name'] = $mapped['first name'] ?? $mapped['first_name'] ?? '';
            $data['last_name']  = $mapped['last name']  ?? $mapped['last_name']  ?? '';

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

                $data['job_title']              = null;
                $data['department']             = null;
                $data['institution']            = null;
                $data['territory']              = null;
                $data['broad_subject_id']       = null;
                $data['broad_subject_other']    = null;
                $data['specific_subject_id']    = null;
                $data['specific_subject_other'] = null;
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

                $data['position'] = null;
                $data['industry'] = null;
                $data['company']  = null;
            }

            // ── Contact fields ───────────────────────────────
            $data['country'] = $mapped['country'] ?? '';
            $data['phone']   = $mapped['phone']   ?? '';
            $data['notes']   = $mapped['notes']   ?? '';
            $emailVal        = $mapped['email']   ?? '';
            $data['email']   = $emailVal;

            if ($currentPeerType === 'academic') {
                $data['territory'] = $mapped['territory'] ?? '';
                $this->requireValue($errors, 'territory', 'Territory', $data['territory']);
            }

            $this->requireValue($errors, 'country', 'Country', $data['country']);
            $this->requireValue($errors, 'phone', 'Phone', $data['phone']);
            $this->requireValue($errors, 'notes', 'Notes', $data['notes']);
            $this->requireValue($errors, 'email', 'Email', $emailVal);
            if ($emailVal && !filter_var($emailVal, FILTER_VALIDATE_EMAIL)) {
                if ($this->isRequired('email')) {
                    $errors[] = "Kolom Email: format '{$emailVal}' tidak valid.";
                } else {
                    $warnings[] = "Kolom Email: format '{$emailVal}' tidak valid (diabaikan saat import).";
                }
                $data['email'] = '';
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

            if ($currentPeerType === 'academic') {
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
            }

            // ── Full name ────────────────────────────────────
            $parts = array_filter([$data['title'], $data['first_name'], $data['last_name']]);
            $data['full_name'] = implode(' ', $parts);

            // ── Duplicate check ──────────────────────────────
            $isDuplicate = false;
            if (empty($errors) && $data['full_name']) {
                $dupQuery = PeerRecord::where([
                    'peer_type' => $data['peer_type'],
                    'year'      => $data['year'],
                ])->whereRaw('LOWER(full_name) = ?', [strtolower($data['full_name'])]);

                if ($currentPeerType === 'employer') {
                    $dupQuery->where('company', $data['company']);
                    $isDuplicate = $dupQuery->exists();
                    if ($isDuplicate) {
                        $warnings[] = "Potensi duplikat: '{$data['full_name']}' dari '{$data['company']}' ({$data['peer_type']}, {$data['year']}) sudah ada di sistem.";
                    }
                } else {
                    $dupQuery->where('institution', $data['institution']);
                    $isDuplicate = $dupQuery->exists();
                    if ($isDuplicate) {
                        $warnings[] = "Potensi duplikat: '{$data['full_name']}' dari '{$data['institution']}' ({$data['peer_type']}, {$data['year']}) sudah ada di sistem.";
                    }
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

    private function normalizeHeader(string $header): string
    {
        return strtolower(trim(str_replace(['*', '(optional)', '(opsional)'], '', $header)));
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
