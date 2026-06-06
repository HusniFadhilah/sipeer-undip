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

            // ── Job fields ───────────────────────────────────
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

            // ── Contact fields ───────────────────────────────
            $data['country']   = $mapped['country']   ?? '';
            $data['territory'] = $mapped['territory'] ?? '';
            $data['phone']     = $mapped['phone']     ?? '';
            $data['notes']     = $mapped['notes']     ?? '';
            $emailVal          = $mapped['email']     ?? '';
            $data['email']     = $emailVal;

            $this->requireValue($errors, 'country', 'Country', $data['country']);
            $this->requireValue($errors, 'territory', 'Territory', $data['territory']);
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

            // ── Source ───────────────────────────────────────
            $srcRaw = $mapped['source'] ?? '';
            $this->requireValue($errors, 'source', 'Source', $srcRaw);
            $src = $this->findFaculty($srcRaw);
            if (!$src && $srcRaw !== '') {
                $errors[] = "Kolom Source: '{$srcRaw}' tidak ditemukan dalam master SIPEER. Pastikan nama persis sama.";
            } elseif (!$src) {
                // default to faculty if role=faculty
                $src = $user->isFaculty() ? Faculty::find($user->faculty_id) : null;
            }
            $data['source_faculty_id'] = $src?->id;

            // ── Broad Subject ────────────────────────────────
            $broadRaw  = $mapped['broad subject'] ?? $mapped['broad_subject'] ?? '';
            $broad     = $broadRaw ? ($this->broadMap[strtolower($broadRaw)] ?? null) : null;
            $this->requireValue($errors, 'broad_subject', 'Broad Subject', $broadRaw);

            if (!$broad && $broadRaw !== '') {
                $errors[] = "Kolom Broad Subject: '{$broadRaw}' tidak dikenali. Pilihan valid: " . implode(', ', $this->validBroads) . ".";
            } elseif ($broad) {
                $data['broad_subject_id'] = $broad->id;
            }

            // ── Specific Subject ─────────────────────────────
            $specRaw  = $mapped['specific subject'] ?? $mapped['specific_subject'] ?? '';
            $specific = $specRaw ? ($this->specificMap[strtolower($specRaw)] ?? null) : null;
            $this->requireValue($errors, 'specific_subject', 'Specific Subject', $specRaw);

            if (!$specific && $specRaw !== '') {
                $errors[] = "Kolom Specific Subject: '{$specRaw}' tidak dikenali. Pilih dari daftar yang tersedia di dropdown template.";
            } elseif ($broad && $specific->broad_subject_id !== $broad->id) {
                // Subject found but belongs to wrong broad
                $validForBroad = array_map(
                    fn($ss) => $ss->name,
                    array_values($this->specByBroad[$broad->id] ?? [])
                );
                $sample = implode(', ', array_slice($validForBroad, 0, 5));
                $errors[] = "Kolom Specific Subject: '{$specRaw}' tidak termasuk dalam '{$broad->name}'.\nContoh valid untuk '{$broad->name}': {$sample}...";
            } elseif ($specific) {
                $data['specific_subject_id'] = $specific->id;
            }

            // ── Full name ────────────────────────────────────
            $parts = array_filter([$data['title'], $data['first_name'], $data['last_name']]);
            $data['full_name'] = implode(' ', $parts);

            // ── Duplicate check ──────────────────────────────
            $isDuplicate = false;
            if (empty($errors) && $data['full_name']) {
                $isDuplicate = PeerRecord::where([
                    'peer_type'   => $data['peer_type'],
                    'year'        => $data['year'],
                    'institution' => $data['institution'],
                ])->whereRaw('LOWER(full_name) = ?', [strtolower($data['full_name'])])->exists();

                if ($isDuplicate) {
                    $warnings[] = "Potensi duplikat: '{$data['full_name']}' dari '{$data['institution']}' ({$data['peer_type']}, {$data['year']}) sudah ada di sistem.";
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
        $requiredSignals = ['year', 'peer type', 'first name', 'institution', 'broad subject'];
        $maxScanRows = min(10, count($rows));

        for ($i = 0; $i < $maxScanRows; $i++) {
            $headers = array_map(
                fn($h) => $this->normalizeHeader((string) $h),
                (array) $rows[$i]
            );

            $score = 0;
            foreach ($requiredSignals as $signal) {
                if (in_array($signal, $headers, true)) {
                    $score++;
                }
            }

            if ($score >= 4) {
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
