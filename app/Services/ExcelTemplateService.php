<?php

namespace App\Services;

use App\Models\AcademicJobTitle;
use App\Models\BroadSubject;
use App\Models\Country;
use App\Models\EmployerIndustry;
use App\Models\EmployerPosition;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\SpecificSubject;
use App\Models\Territory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\NamedRange;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExcelTemplateService
{
    private const ACADEMIC_LAST_COLUMN = 'R';
    private const EMPLOYER_LAST_COLUMN = 'N';
    private const HEADER_ROW = 5;
    private const SAMPLE_ROW = 6;
    private const DATA_START_ROW = 7;
    private const EXPORT_DATA_START_ROW = 6;
    private const MAX_ROW = 506; // title rows(1-4) + header(5) + sample(6) + 500 data rows

    public function generate(string $peerType, ?iterable $records = null): Spreadsheet
    {
        $faculties      = Faculty::where('is_active', true)->orderBy('code')->get();
        $broadSubjects  = BroadSubject::where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::where('is_active', true)
            ->with('broadSubject')
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries   = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)->orderBy('name')->get();
        $positions   = EmployerPosition::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $industries  = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $jobTitles   = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $requiredMap = ImportColumnSetting::requiredMap();
        $isRequired = fn(string $key): bool => (bool) ($requiredMap[$key] ?? true);
        $titleLastColumn = $peerType === 'employer' ? self::EMPLOYER_LAST_COLUMN : self::ACADEMIC_LAST_COLUMN;

        $book = new Spreadsheet();
        $book->getProperties()
            ->setCreator('SIPEER UNDIP')
            ->setTitle('Template Import ' . ucfirst($peerType) . ' Peer – SIPEER UNDIP')
            ->setSubject('SIPEER Import Template')
            ->setDescription('Template resmi SIPEER Universitas Diponegoro');

        /* ─────────────────────────────────────────────────────
         |  SHEET 1: Lookup (hidden) – reference data
         ───────────────────────────────────────────────────── */
        $lk = $book->getActiveSheet()->setTitle('Lookup');
        $lk->setSheetState(Worksheet::SHEETSTATE_VERYHIDDEN);

        // A: peer type for this template only
        $lk->setCellValue('A1', $peerType);
        $peerTypeCount = 1;

        // B: titles
        $titles = [
            'Prof.',
            'Dr.',
            'Prof. Dr.',
            'Assoc. Prof.',
            'Assoc. Prof. Dr.',
            'Mr.',
            'Ms.',
            'Mrs.',
            'Ir.',
            'Dr. Ir.',
            'Drs.',
            'Dra.'
        ];
        foreach ($titles as $i => $t) {
            $lk->setCellValue('B' . ($i + 1), $t);
        }
        $titleCount = count($titles);

        // C: faculty names
        foreach ($faculties as $i => $f) {
            $lk->setCellValue('C' . ($i + 1), $f->name);
        }
        $facCount = $faculties->count();

        // D: broad subject names
        foreach ($broadSubjects as $i => $bs) {
            $lk->setCellValue('D' . ($i + 1), $bs->name);
        }
        $broadCount = $broadSubjects->count();

        // E: all specific subject names (flat list for dropdown)
        foreach ($specificSubjects as $i => $ss) {
            $lk->setCellValue('E' . ($i + 1), $ss->name);
        }
        // F:G maps Broad Subject names to named ranges; H+ stores specific subjects by broad.
        foreach ($broadSubjects as $i => $bs) {
            $rangeName = 'BS_' . ($i + 1);
            $mapRow = $i + 1;
            $listCol = Coordinate::stringFromColumnIndex(8 + $i); // H, I, J, ...
            $items = $specificSubjects->where('broad_subject_id', $bs->id)->values();

            $lk->setCellValue('F' . $mapRow, $bs->name);
            $lk->setCellValue('G' . $mapRow, $rangeName);

            foreach ($items as $itemIndex => $ss) {
                $lk->setCellValue($listCol . ($itemIndex + 1), $ss->name);
            }

            if ($items->isNotEmpty()) {
                $book->addDefinedName(new NamedRange(
                    $rangeName,
                    $lk,
                    "\${$listCol}\$1:\${$listCol}\$" . $items->count()
                ));
            }
        }

        // Country/Territory lookup data
        // Cols after specific subject cols: countryCol, terrMapKeyCol, terrMapValCol, then per-country territory lists
        $countryCol   = Coordinate::stringFromColumnIndex(8 + $broadCount);       // country names
        $terrMapKeyCol = Coordinate::stringFromColumnIndex(8 + $broadCount + 1);  // country → range name map (key)
        $terrMapValCol = Coordinate::stringFromColumnIndex(8 + $broadCount + 2);  // country → range name map (value)
        $countryCount  = $countries->count();

        foreach ($countries as $i => $country) {
            $lk->setCellValue($countryCol . ($i + 1), $country->name);
        }

        foreach ($countries as $i => $country) {
            $rangeName   = 'TERR_' . preg_replace('/[^A-Za-z0-9]/', '_', $country->name);
            $mapRow      = $i + 1;
            $listCol     = Coordinate::stringFromColumnIndex(8 + $broadCount + 3 + $i);
            $countryTerrs = $territories->where('country_id', $country->id)->values();

            $lk->setCellValue($terrMapKeyCol . $mapRow, $country->name);
            $lk->setCellValue($terrMapValCol . $mapRow, $rangeName);

            foreach ($countryTerrs as $j => $terr) {
                $lk->setCellValue($listCol . ($j + 1), $terr->name);
            }

            if ($countryTerrs->isNotEmpty()) {
                $book->addDefinedName(new NamedRange(
                    $rangeName,
                    $lk,
                    "\${$listCol}\$1:\${$listCol}\$" . $countryTerrs->count()
                ));
            }
        }

        $positionCol = Coordinate::stringFromColumnIndex(8 + $broadCount + 3 + $countryCount);
        $positionCount = $positions->count();
        foreach ($positions as $i => $position) {
            $lk->setCellValue($positionCol . ($i + 1), $position->name);
        }
        $positionListLastRow = max(1, $positionCount);

        $industryCol = Coordinate::stringFromColumnIndex(9 + $broadCount + 3 + $countryCount);
        $industryCount = $industries->count();
        foreach ($industries as $i => $industry) {
            $lk->setCellValue($industryCol . ($i + 1), $industry->name);
        }
        $industryListLastRow = max(1, $industryCount);

        $jobTitleCol = Coordinate::stringFromColumnIndex(10 + $broadCount + 3 + $countryCount);
        $jobTitleCount = $jobTitles->count();
        foreach ($jobTitles as $i => $jobTitle) {
            $lk->setCellValue($jobTitleCol . ($i + 1), $jobTitle->name);
        }
        $jobTitleListLastRow = max(1, $jobTitleCount);

        /* ─────────────────────────────────────────────────────
         |  SHEET 2: Template (main data entry)
         ───────────────────────────────────────────────────── */
        $ws = $book->createSheet()->setTitle('Template');
        $book->setActiveSheetIndexByName('Template');
        $ws->getTabColor()->setRGB('F37021');
        $ws->getDefaultRowDimension()->setRowHeight(20);

        $isExport = $records !== null;
        $peerTypeLabel = ucfirst($peerType) . ' Peer';
        $documentLabel = $isExport ? 'Export Data ' . $peerTypeLabel : 'Template Upload ' . $peerTypeLabel;

        // Title area, matching the official spreadsheet layout: logo at left,
        // document identity centered, then column headers below it.
        $ws->mergeCells('A1:' . $titleLastColumn . '1');
        $ws->mergeCells('D2:' . $titleLastColumn . '2');
        $ws->mergeCells('D3:' . $titleLastColumn . '3');
        $ws->mergeCells('D4:' . $titleLastColumn . '4');
        $ws->getRowDimension(1)->setRowHeight(8);
        $ws->getRowDimension(2)->setRowHeight(24);
        $ws->getRowDimension(3)->setRowHeight(21);
        $ws->getRowDimension(4)->setRowHeight(18);
        $ws->setCellValue('D2', 'Sistem Informasi Academic & Employer Peer (SIPEER) Universitas Diponegoro');
        $ws->setCellValue('D3', $documentLabel);
        $ws->setCellValue('D4', $isExport ? 'Data hasil export dari SIPEER UNDIP (' . date('Y-m-d H:i') . ')' : 'Gunakan baris header dan dropdown resmi pada template ini');

        $ws->getStyle('D2:' . $titleLastColumn . '4')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);
        $ws->getStyle('D2')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('000000');
        $ws->getStyle('D3')->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('000000');
        $ws->getStyle('D4')->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('002060');

        $logoPath = public_path('images/logo-undip.png');
        if (is_file($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo UNDIP');
            $drawing->setDescription('Logo Universitas Diponegoro');
            $drawing->setPath($logoPath);
            $drawing->setHeight(48);
            $drawing->setCoordinates('A2');
            $drawing->setOffsetX(14);
            $drawing->setOffsetY(2);
            $drawing->setWorksheet($ws);
        }

        // ── Column definitions ─────────────────────────────
        if ($peerType === 'employer') {
            $columns = [
                'A' => ['Year',        $isRequired('year'),       10],
                'B' => ['Peer Type',   $isRequired('peer_type'),  13],
                'C' => ['Fakultas',    $isRequired('faculty'),    30],
                'D' => ['Title',       $isRequired('title'),      12],
                'E' => ['First Name',  $isRequired('first_name'), 18],
                'F' => ['Last Name',   $isRequired('last_name'),  18],
                'G' => ['Position',    $isRequired('position'),   28],
                'H' => ['Industry',    $isRequired('industry'),   22],
                'I' => ['Company',     $isRequired('company'),    32],
                'J' => ['Country',     $isRequired('country'),    16],
                'K' => ['Email',       $isRequired('email'),      26],
                'L' => ['Phone',       $isRequired('phone'),      15],
                'M' => ['Notes',       $isRequired('notes'),      28],
                'N' => ['Kontak Person Fakultas', false,           22],
            ];
            $titleLastColumn = self::EMPLOYER_LAST_COLUMN;
        } else {
            $columns = [
                'A' => ['Year',              $isRequired('year'),             10],
                'B' => ['Peer Type',         $isRequired('peer_type'),        13],
                'C' => ['Fakultas',          $isRequired('faculty'),          30],
                'D' => ['Title',             $isRequired('title'),            12],
                'E' => ['First Name',        $isRequired('first_name'),       18],
                'F' => ['Last Name',         $isRequired('last_name'),        18],
                'G' => ['Job Title',         $isRequired('job_title'),        28],
                'H' => ['Department',        $isRequired('department'),       22],
                'I' => ['Institution',       $isRequired('institution'),      32],
                'J' => ['Country',           $isRequired('country'),          20],
                'K' => ['Email',             $isRequired('email'),            26],
                'L' => ['Broad Subject',     $isRequired('broad_subject'),    26],
                'M' => ['Specific Subject',  $isRequired('specific_subject'), 28],
                'N' => ['Phone',             $isRequired('phone'),            15],
                'O' => ['Notes',             $isRequired('notes'),            28],
                'P' => ['Broad Subject Other',    false, 26],
                'Q' => ['Specific Subject Other', false, 28],
                'R' => ['Kontak Person Fakultas', false, 22],
            ];
            $titleLastColumn = self::ACADEMIC_LAST_COLUMN;
        }

        // ── Draw header row ────────────────────────────────
        foreach ($columns as $col => [$label, $required, $width]) {
            $ws->getColumnDimension($col)->setWidth($width);
            $cellAddr = $col . self::HEADER_ROW;
            $ws->setCellValue($cellAddr, $required ? $label . ' *' : $label);

            $ws->getStyle($cellAddr)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('F37021');
            $ws->getStyle($cellAddr)->getFont()
                ->setBold(true)->setSize(10)
                ->setColor(new Color('FFFFFF'));
            $ws->getStyle($cellAddr)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);
        }

        // Header borders – inner white thin, outer orange medium
        $headerRange = 'A' . self::HEADER_ROW . ':' . $titleLastColumn . self::HEADER_ROW;
        $ws->getStyle($headerRange)->getBorders()
            ->getAllBorders()->setBorderStyle(Border::BORDER_THIN)
            ->getColor()->setRGB('FFFFFF');
        $ws->getStyle($headerRange)->getBorders()
            ->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)
            ->getColor()->setRGB('C25010');
        $ws->getStyle('A' . self::HEADER_ROW)->getBorders()
            ->getLeft()->setBorderStyle(Border::BORDER_MEDIUM)
            ->getColor()->setRGB('C25010');
        $ws->getStyle($headerRange)->getBorders()
            ->getTop()->setBorderStyle(Border::BORDER_MEDIUM)
            ->getColor()->setRGB('C25010');
        $ws->getStyle($titleLastColumn . self::HEADER_ROW)->getBorders()
            ->getRight()->setBorderStyle(Border::BORDER_MEDIUM)
            ->getColor()->setRGB('C25010');

        $ws->getRowDimension(self::HEADER_ROW)->setRowHeight(38);
        $ws->freezePane('A' . self::DATA_START_ROW);  // freeze title + header + sample row

        // ── Sample row (template only) / Export data ──────
        $sampleRow   = self::SAMPLE_ROW;
        $sampleRange = 'A' . self::SAMPLE_ROW . ':' . $titleLastColumn . self::SAMPLE_ROW;
        $lastDataRow = null;

        if ($records === null) {
            $firstBroad = $broadSubjects->first();
            $firstSpec  = $specificSubjects->where('broad_subject_id', $firstBroad?->id)->first();
            $firstPosition = $positions->first()?->name ?? 'Chief Executive Officer';
            $firstIndustry = $industries->first()?->name ?? '';
            $firstJobTitle = $jobTitles->first()?->name ?? '';

            $ws->setCellValue("A{$sampleRow}", (int) date('Y'));
            $ws->setCellValue("B{$sampleRow}", $peerType);
            $ws->setCellValue("C{$sampleRow}", $faculties->first()?->name ?? '');
            $ws->setCellValue("D{$sampleRow}", 'Prof.');
            $ws->setCellValue("E{$sampleRow}", 'John');
            $ws->setCellValue("F{$sampleRow}", 'Doe');

            if ($peerType === 'employer') {
                $ws->setCellValue("G{$sampleRow}", $firstPosition);
                $ws->setCellValue("H{$sampleRow}", $firstIndustry);
                $ws->setCellValue("I{$sampleRow}", 'Tech Corp International');
                $ws->setCellValue("J{$sampleRow}", 'United States');
                $ws->setCellValue("K{$sampleRow}", 'john.doe@techcorp.com');
                $ws->setCellValue("L{$sampleRow}", '+1-617-555-0100');
                $ws->setCellValue("M{$sampleRow}", '<- Ini hanyalah baris contoh saja. Silahkan dihapus');
                $ws->setCellValue("N{$sampleRow}", '');
            } else {
                $ws->setCellValue("G{$sampleRow}", $firstJobTitle);
                $ws->setCellValue("H{$sampleRow}", 'Engineering Department');
                $ws->setCellValue("I{$sampleRow}", 'Massachusetts Institute of Technology');
                $ws->setCellValue("J{$sampleRow}", 'United States');
                $ws->setCellValue("K{$sampleRow}", 'john.doe@mit.edu');
                $ws->setCellValue("L{$sampleRow}", $firstBroad?->name ?? '');
                $ws->setCellValue("M{$sampleRow}", $firstSpec?->name ?? '');
                $ws->setCellValue("N{$sampleRow}", '+1-617-555-0100');
                $ws->setCellValue("O{$sampleRow}", '<- Ini hanyalah baris contoh saja. Silahkan dihapus');
                $ws->setCellValue("P{$sampleRow}", '');
                $ws->setCellValue("Q{$sampleRow}", '');
                $ws->setCellValue("R{$sampleRow}", '');
            }

            $ws->getStyle($sampleRange)->getFill()
                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFF4EC');
            $ws->getStyle($sampleRange)->getFont()->setItalic(true)->getColor()->setRGB('A0522D');
            $ws->getStyle($sampleRange)->getBorders()
                ->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)
                ->getColor()->setRGB('F37021');
        } else {
            $row = self::EXPORT_DATA_START_ROW;
            foreach ($records as $record) {
                if ($peerType === 'employer') {
                    $rowData = [
                        $record->year,
                        $record->peer_type,
                        $record->faculty?->name,
                        $record->title,
                        $record->first_name,
                        $record->last_name,
                        $record->position,
                        $record->industry,
                        $record->company,
                        $record->country,
                        $record->email,
                        $record->phone,
                        $record->notes,
                        $record->faculty_contact_person,
                    ];
                } else {
                    $rowData = [
                        $record->year,
                        $record->peer_type,
                        $record->faculty?->name,
                        $record->title,
                        $record->first_name,
                        $record->last_name,
                        $record->job_title,
                        $record->department,
                        $record->institution,
                        $record->country,
                        $record->email,
                        $record->broadSubject?->name,
                        $record->specificSubject?->name,
                        $record->phone,
                        $record->notes,
                        $record->broad_subject_other,
                        $record->specific_subject_other,
                        $record->faculty_contact_person,
                    ];
                }
                $ws->fromArray($rowData, null, "A{$row}");

                if ($row % 2 === 0) {
                    $ws->getStyle("A{$row}:" . $titleLastColumn . "{$row}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F9FAFB');
                }

                $row++;
            }

            $lastDataRow = max(self::EXPORT_DATA_START_ROW, $row - 1);
            $ws->getStyle('A' . self::EXPORT_DATA_START_ROW . ':' . $titleLastColumn . "{$lastDataRow}")->getBorders()
                ->getAllBorders()->setBorderStyle(Border::BORDER_HAIR)
                ->getColor()->setRGB('E5E7EB');
        }

        // ── Data rows – zebra striping ─────────────────────
        $visibleStartRow = $records === null ? self::SAMPLE_ROW : self::EXPORT_DATA_START_ROW;
        $visibleEndRow = max($visibleStartRow + 50, $lastDataRow ?? $visibleStartRow);

        for ($row = self::DATA_START_ROW; $row <= $visibleEndRow; $row++) {
            if ($row % 2 === 0) {
                $ws->getStyle("A{$row}:" . $titleLastColumn . "{$row}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F9FAFB');
            }
        }

        // Grid borders for visible data area
        $ws->getStyle("A{$visibleStartRow}:" . $titleLastColumn . "{$visibleEndRow}")->getBorders()
            ->getAllBorders()->setBorderStyle(Border::BORDER_HAIR)
            ->getColor()->setRGB('E5E7EB');
        $ws->getStyle($headerRange)->getBorders()
            ->getBottom()->setBorderStyle(Border::BORDER_MEDIUM)
            ->getColor()->setRGB('C25010');

        // Data validations start below the title and header area.
        $lastRow = self::MAX_ROW;
        $validationStartRow = $records === null ? self::DATA_START_ROW : self::EXPORT_DATA_START_ROW;

        // A: Year (integer 2000–2099)
        $ws->getDataValidation("A{$validationStartRow}:A{$lastRow}")
            ->setType(DataValidation::TYPE_WHOLE)
            ->setErrorStyle(DataValidation::STYLE_STOP)
            ->setAllowBlank(!$isRequired('year'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)
            ->setPromptTitle('📅 Tahun Data (Wajib)')
            ->setPrompt("Masukkan tahun data.\nFormat: 4 angka (2000–2099)\nContoh: 2025 atau 2026")
            ->setErrorTitle('Tahun Tidak Valid')
            ->setError("Harus angka 4 digit antara 2000–2099.\nContoh: 2026")
            ->setOperator(DataValidation::OPERATOR_BETWEEN)
            ->setFormula1('2000')->setFormula2('2099');

        // B: Peer Type (dropdown)
        $ws->getDataValidation("B{$validationStartRow}:B{$lastRow}")
            ->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle(DataValidation::STYLE_STOP)
            ->setAllowBlank(!$isRequired('peer_type'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
            ->setPromptTitle('🎯 Peer Type (Wajib)')
            ->setPrompt("Pilih jenis peer dari dropdown:\n• academic  → peer akademik/universitas\n• employer → peer industri/perusahaan")
            ->setErrorTitle('Peer Type Tidak Valid')
            ->setError("Harus 'academic' atau 'employer'.\nPilih dari dropdown.")
            ->setFormula1("Lookup!\$A\$1:\$A\${$peerTypeCount}");

        // C: Fakultas (dropdown)
        $ws->getDataValidation("C{$validationStartRow}:C{$lastRow}")
            ->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle(DataValidation::STYLE_STOP)
            ->setAllowBlank(!$isRequired('faculty'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
            ->setPromptTitle('🏫 Fakultas Penginput (Wajib)')
            ->setPrompt("Pilih fakultas/unit yang menginput data.\nHarus salah satu dari 14 unit UNDIP.")
            ->setErrorTitle('Fakultas Tidak Ditemukan')
            ->setError("Nama fakultas tidak cocok dengan master data SIPEER.\nPilih dari dropdown yang tersedia.")
            ->setFormula1("Lookup!\$C\$1:\$C\${$facCount}");

        // D: Title (optional dropdown, warning only)
        $ws->getDataValidation("D{$validationStartRow}:D{$lastRow}")
            ->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle($isRequired('title') ? DataValidation::STYLE_STOP : DataValidation::STYLE_INFORMATION)
            ->setAllowBlank(!$isRequired('title'))
            ->setShowInputMessage(true)->setShowErrorMessage($isRequired('title'))->setShowDropDown(true)
            ->setPromptTitle('Title ' . ($isRequired('title') ? '(Wajib)' : '(Opsional)'))
            ->setPrompt("Gelar atau sapaan.\nPilih dari dropdown atau ketik manual.\nContoh: Prof., Dr., Mr., Ms., Ir.")
            ->setFormula1("Lookup!\$B\$1:\$B\${$titleCount}");

        // E: First Name (required, min length 1)
        $ws->getDataValidation("E{$validationStartRow}:E{$lastRow}")
            ->setType(DataValidation::TYPE_TEXTLENGTH)
            ->setErrorStyle(DataValidation::STYLE_STOP)
            ->setAllowBlank(!$isRequired('first_name'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)
            ->setPromptTitle('👤 First Name (Wajib)')
            ->setPrompt("Nama depan peer.\nWajib diisi, tidak boleh kosong.")
            ->setErrorTitle('First Name Kosong')
            ->setError("First Name wajib diisi.\nMinimal 1 karakter.")
            ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
            ->setFormula1('1');

        if ($peerType === 'employer') {
            // G: Position (required)
            $ws->getDataValidation("G{$validationStartRow}:G{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('position'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('💼 Position (Wajib)')
                ->setPrompt("Jabatan responden employer.\nPilih dari daftar QS-oriented atau ketik manual.\nContoh: HR Manager, Talent Acquisition Manager, Director")
                ->setErrorTitle('Position')
                ->setError("Position belum ada di daftar master, namun data tetap tersimpan.")
                ->setFormula1("Lookup!\${$positionCol}\$1:\${$positionCol}\${$positionListLastRow}");

            // H: Industry (required)
            $ws->getDataValidation("H{$validationStartRow}:H{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('industry'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('🏭 Industry (Wajib)')
                ->setPrompt("Sektor industri perusahaan.\nPilih dari master Employer Industry atau ketik manual jika belum tersedia.")
                ->setErrorTitle('Industry')
                ->setError("Industry belum ada di daftar master, namun data tetap tersimpan.")
                ->setFormula1("Lookup!\${$industryCol}\$1:\${$industryCol}\${$industryListLastRow}");

            // I: Company (required)
            $ws->getDataValidation("I{$validationStartRow}:I{$lastRow}")
                ->setType(DataValidation::TYPE_TEXTLENGTH)
                ->setErrorStyle(DataValidation::STYLE_STOP)
                ->setAllowBlank(false)
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle('🏢 Company (Wajib)')
                ->setPrompt("Nama perusahaan.\nWajib diisi.\nContoh: PT Pertamina, Shell International, Google Inc.")
                ->setErrorTitle('Company Kosong')
                ->setError("Company wajib diisi.")
                ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
                ->setFormula1('1');

            // J: Country
            $ws->getDataValidation("J{$validationStartRow}:J{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('country'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('Country ' . ($isRequired('country') ? '(Wajib)' : '(Opsional)'))
                ->setPrompt("Negara asal perusahaan.\nPilih dari dropdown atau ketik manual.")
                ->setErrorTitle('Country')
                ->setError("Negara belum ada di daftar master, namun data tetap tersimpan.")
                ->setFormula1("Lookup!\${$countryCol}\$1:\${$countryCol}\${$countryCount}");

            // K: Email
            $ws->getDataValidation("K{$validationStartRow}:K{$lastRow}")
                ->setType(DataValidation::TYPE_CUSTOM)
                ->setErrorStyle($isRequired('email') ? DataValidation::STYLE_STOP : DataValidation::STYLE_WARNING)
                ->setAllowBlank(!$isRequired('email'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle('Email ' . ($isRequired('email') ? '(Wajib)' : '(Opsional)'))
                ->setPrompt("Alamat email kontak.\nJika diisi, gunakan format yang valid.")
                ->setErrorTitle('Format Email Tidak Valid')
                ->setError("Format email tidak valid.\nContoh: john@company.com")
                ->setFormula1($isRequired('email')
                    ? "AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5)"
                    : "OR(LEN(K{$validationStartRow})=0,AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5))");
        } else {
            // G: Job Title (required)
            $ws->getDataValidation("G{$validationStartRow}:G{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('job_title'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('💼 Job Title (Wajib)')
                ->setPrompt("Jabatan akademik.\nPilih dari master Academic Job Title atau ketik manual jika belum tersedia.")
                ->setErrorTitle('Job Title')
                ->setError("Job Title belum ada di daftar master, namun data tetap tersimpan.")
                ->setFormula1("Lookup!\${$jobTitleCol}\$1:\${$jobTitleCol}\${$jobTitleListLastRow}");

            // I: Institution (required)
            $ws->getDataValidation("I{$validationStartRow}:I{$lastRow}")
                ->setType(DataValidation::TYPE_TEXTLENGTH)
                ->setErrorStyle(DataValidation::STYLE_STOP)
                ->setAllowBlank(!$isRequired('institution'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle('🏢 Institution (Wajib)')
                ->setPrompt("Nama institusi/universitas/perusahaan.\nWajib diisi.\nContoh: MIT, Shell International, PT Pertamina")
                ->setErrorTitle('Institution Kosong')
                ->setError("Institution wajib diisi.")
                ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
                ->setFormula1('1');

            // J: Country (text field, optional dropdown)
            $ws->getDataValidation("J{$validationStartRow}:J{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('country'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('Country ' . ($isRequired('country') ? '(Wajib)' : '(Opsional)'))
                ->setPrompt("Negara asal institusi.\nPilih dari dropdown atau ketik manual.\nContoh: Indonesia, United States, Japan")
                ->setErrorTitle('Country')
                ->setError("Negara belum ada di daftar master, namun data tetap tersimpan.\nDisarankan pilih dari dropdown untuk konsistensi.")
                ->setFormula1("Lookup!\${$countryCol}\$1:\${$countryCol}\${$countryCount}");

            // K: Email (optional, format warning)
            $ws->getDataValidation("K{$validationStartRow}:K{$lastRow}")
                ->setType(DataValidation::TYPE_CUSTOM)
                ->setErrorStyle($isRequired('email') ? DataValidation::STYLE_STOP : DataValidation::STYLE_WARNING)
                ->setAllowBlank(!$isRequired('email'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle('Email ' . ($isRequired('email') ? '(Wajib)' : '(Opsional)'))
                ->setPrompt("Alamat email kontak.\nJika diisi, gunakan format yang valid.\nContoh: nama@institusi.ac.id")
                ->setErrorTitle('Format Email Tidak Valid')
                ->setError("Format email tidak valid.\nContoh yang benar: john@example.com\n\nKlik OK untuk tetap menyimpan, Cancel untuk koreksi.")
                ->setFormula1($isRequired('email')
                    ? "AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5)"
                    : "OR(LEN(K{$validationStartRow})=0,AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5))");

            // L: Broad Subject (dropdown)
            $ws->getDataValidation("L{$validationStartRow}:L{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_WARNING)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('📚 Broad Subject (Wajib)')
                ->setPrompt("Pilih kategori bidang ilmu utama dari dropdown.\n⚠ Jika tidak ada di daftar → kosongkan kolom ini\n   dan isi kolom P (Broad Subject Other).")
                ->setErrorTitle('Broad Subject Tidak Valid')
                ->setError("Nama tidak cocok dengan dropdown.\nPilih dari list, atau kosongkan dan isi kolom P.")
                ->setFormula1("Lookup!\$D\$1:\$D\${$broadCount}");

            // M: Specific Subject (dropdown)
            $ws->getDataValidation("M{$validationStartRow}:M{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_WARNING)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle('🔬 Specific Subject (Wajib)')
                ->setPrompt("Pilih bidang ilmu detail sesuai Broad Subject di L.\n⚠ Jika tidak ada di daftar → kosongkan kolom ini\n   dan isi kolom Q (Specific Subject Other).")
                ->setErrorTitle('Specific Subject Tidak Valid')
                ->setError("Nama tidak cocok dropdown. Pilih dari list,\natau kosongkan dan isi kolom Q.")
                ->setFormula1("INDIRECT(VLOOKUP(\$L{$validationStartRow},Lookup!\$F\$1:\$G\${$broadCount},2,FALSE))");

            // P: Broad Subject Other
            $ws->getDataValidation("P{$validationStartRow}:P{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle('📝 Broad Subject Other (Opsional)')
                ->setPrompt("Isi HANYA jika bidang ilmu tidak ada di dropdown kolom L.\nKosongkan kolom L dan tulis nama bidang ilmu di sini.\nContoh: Machine Learning, Bioteknologi Laut");

            // Q: Specific Subject Other
            $ws->getDataValidation("Q{$validationStartRow}:Q{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle('📝 Specific Subject Other (Opsional)')
                ->setPrompt("Isi HANYA jika specific subject tidak ada di dropdown kolom M.\nKosongkan kolom M dan tulis nama specific subject di sini.\nContoh: Deep Learning, Genomics");
        } // end peerType branch

        // Text hint columns
        if ($peerType === 'employer') {
            $textHints = [
                'F' => ['last_name', 'Last Name', 'Nama belakang peer.'],
                'L' => ['phone', 'Phone', "Nomor telepon beserta kode negara.\nContoh: +62-21-5550100 (Indonesia), +1-617-555-0100 (AS)"],
                'M' => ['notes', 'Notes', 'Catatan tambahan.'],
                'N' => ['faculty_contact_person', 'Kontak Person Fakultas', "Nama kontak person dari fakultas yang menginput data.\nOpsional."],
            ];
        } else {
            $textHints = [
                'F' => ['last_name', 'Last Name', 'Nama belakang peer.'],
                'H' => ['department', 'Department', "Departemen/unit kerja.\nContoh: Dept. of Computer Science"],
                'N' => ['phone', 'Phone', "Nomor telepon beserta kode negara.\nContoh: +62-21-5550100 (Indonesia), +1-617-555-0100 (AS)"],
                'O' => ['notes', 'Notes', 'Catatan tambahan.'],
                'R' => ['faculty_contact_person', 'Kontak Person Fakultas', "Nama kontak person dari fakultas yang menginput data.\nOpsional."],
            ];
        }
        foreach ($textHints as $col => [$key, $label, $msg]) {
            $validation = $ws->getDataValidation("{$col}{$validationStartRow}:{$col}{$lastRow}")
                ->setAllowBlank(!$isRequired($key))
                ->setShowInputMessage(true)
                ->setPromptTitle($label . ($isRequired($key) ? ' (Wajib)' : ' (Opsional)'))
                ->setPrompt($msg);

            if ($isRequired($key)) {
                $validation->setType(DataValidation::TYPE_TEXTLENGTH)
                    ->setErrorStyle(DataValidation::STYLE_STOP)
                    ->setShowErrorMessage(true)
                    ->setErrorTitle($label . ' Kosong')
                    ->setError($label . ' wajib diisi.')
                    ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
                    ->setFormula1('1');
            } else {
                $validation->setType(DataValidation::TYPE_NONE)
                    ->setShowErrorMessage(false);
            }
        }

        /* ─────────────────────────────────────────────────────
         |  SHEET 3: Petunjuk (instructions)
         ───────────────────────────────────────────────────── */
        $info = $book->createSheet()->setTitle('Petunjuk');
        $info->getTabColor()->setRGB('002060');
        $info->getColumnDimension('A')->setWidth(5);
        $info->getColumnDimension('B')->setWidth(32);
        $info->getColumnDimension('C')->setWidth(55);

        // Title
        $info->setCellValue('B1', 'PETUNJUK PENGISIAN – TEMPLATE SIPEER UNDIP');
        $info->getStyle('B1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('002060');
        $info->getStyle('B1:C1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E8EFFF');
        $info->getRowDimension(1)->setRowHeight(28);
        $info->mergeCells('B1:C1');
        $info->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        // Subtitle
        $info->setCellValue('B2', 'Template: ' . ucfirst($peerType) . ' Peer | SIPEER UNDIP');
        $info->getStyle('B2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('6B7280');
        $info->mergeCells('B2:C2');

        // Section: Umum
        $info->setCellValue('B4', 'PANDUAN UMUM');
        $info->getStyle('B4')->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('F37021');
        $info->mergeCells('B4:C4');

        if ($peerType === 'employer') {
            $generalRules = [
                ['Halaman aktif', "Isi data di sheet 'Template', bukan sheet ini."],
                ['Baris data', 'Mulai dari baris ke-7. Baris ke-6 adalah contoh - hapus sebelum upload.'],
                ['Kolom wajib (*)', collect($columns)->filter(fn($column) => $column[1])->map(fn($column) => $column[0])->implode(', ')],
                ['Dropdown', 'Kolom Peer Type, Fakultas, Title, Country dipilih dari dropdown.'],
                ['Format file', 'Simpan sebagai .xlsx sebelum upload ke SIPEER.'],
                ['Batas baris', 'Maksimal 500 baris data per file (baris 7-506).'],
            ];
        } else {
            $generalRules = [
                ['Halaman aktif', "Isi data di sheet 'Template', bukan sheet ini."],
                ['Baris data', 'Mulai dari baris ke-7. Baris ke-6 adalah contoh - hapus sebelum upload.'],
                ['Kolom wajib (*)', collect($columns)->filter(fn($column) => $column[1])->map(fn($column) => $column[0])->implode(', ')],
                ['Dropdown', 'Kolom Peer Type, Fakultas, Title, Broad Subject, Specific Subject dipilih dari dropdown.'],
                ['Kesesuaian Subject', 'Specific Subject WAJIB sesuai Broad Subject. Sistem akan validasi saat import.'],
                ['Kolom Other (P & Q)', "Jika bidang ilmu tidak ada di dropdown:\n• Kosongkan kolom L (Broad Subject) dan isi kolom P (Broad Subject Other)\n• Kosongkan kolom M (Specific Subject) dan isi kolom Q (Specific Subject Other)"],
                ['Format file', 'Simpan sebagai .xlsx sebelum upload ke SIPEER.'],
                ['Batas baris', 'Maksimal 500 baris data per file (baris 7-506).'],
            ];
        }

        $row = 5;
        foreach ($generalRules as [$key, $val]) {
            $info->setCellValue('B' . $row, $key);
            $info->setCellValue('C' . $row, $val);
            $info->getStyle('B' . $row)->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('1E293B');
            $info->getStyle('C' . $row)->getFont()->setSize(9)->getColor()->setRGB('374151');
            $info->getStyle('B' . $row . ':C' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
            $info->getRowDimension($row)->setRowHeight(22);
            $row++;
        }

        // Section: Pesan Error Saat Import
        $row++;
        $info->setCellValue('B' . $row, 'PESAN VALIDASI SAAT IMPORT');
        $info->getStyle('B' . $row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('F37021');
        $info->mergeCells("B{$row}:C{$row}");
        $row++;

        if ($peerType === 'employer') {
            $importErrors = [
                ['✓ Valid',               'Baris siap diimport ke SIPEER.'],
                ['Year tidak valid',      'Kolom Year harus angka 4 digit (2000–2099).'],
                ['First Name kosong',     'Kolom First Name wajib diisi.'],
                ['Position kosong',       'Kolom Position wajib diisi.'],
                ['Industry kosong',       'Kolom Industry wajib diisi.'],
                ['Company kosong',        'Kolom Company wajib diisi.'],
                ['Fakultas tidak ditemukan', "Nama Fakultas tidak cocok dengan master SIPEER.\nSalin persis nama dari dropdown."],
                ['Duplikat',              'Data dengan kombinasi First Name + Last Name + Email yang sama sudah ada di sistem atau muncul lebih dari sekali di file.'],
            ];
        } else {
            $importErrors = [
                ['✓ Valid',                       'Baris siap diimport ke SIPEER.'],
                ['Year tidak valid',              'Kolom Year harus angka 4 digit (2000–2099).'],
                ['First Name kosong',             'Kolom First Name wajib diisi.'],
                ['Job Title kosong',              'Kolom Job Title wajib diisi.'],
                ['Institution kosong',            'Kolom Institution wajib diisi.'],
                ['Fakultas tidak ditemukan',      "Nama Fakultas tidak cocok dengan master SIPEER.\nSalin persis nama dari dropdown."],
                ['Broad Subject tidak ditemukan', "Nama Broad Subject tidak cocok.\nGunakan dropdown, atau kosongkan L dan isi kolom P."],
                ['Specific Subject tdk sesuai',   "Specific Subject tidak termasuk dalam Broad Subject.\nAtau kosongkan M dan isi kolom Q (Specific Subject Other)."],
                ['Duplikat',                      'Data dengan kombinasi First Name + Last Name + Email yang sama sudah ada di sistem atau muncul lebih dari sekali di file.'],
            ];
        }

        foreach ($importErrors as [$code, $desc]) {
            $info->setCellValue('B' . $row, $code);
            $info->setCellValue('C' . $row, $desc);
            $color = str_starts_with($code, '✓') ? '15803D' : (str_starts_with($code, '⚠') ? 'B45309' : 'DC2626');
            $info->getStyle('B' . $row)->getFont()->setBold(true)->setSize(9)->getColor()->setRGB($color);
            $info->getStyle('C' . $row)->getFont()->setSize(9)->getColor()->setRGB('374151');
            $info->getStyle('B' . $row . ':C' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
            $info->getRowDimension($row)->setRowHeight(28);
            $row++;
        }

        if ($peerType === 'academic') {
            // Section: Broad → Specific mapping (academic only)
            $row++;
            $info->setCellValue('B' . $row, 'DAFTAR BROAD & SPECIFIC SUBJECT');
            $info->getStyle('B' . $row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('F37021');
            $info->mergeCells("B{$row}:C{$row}");
            $row++;

            $specByBroad = $specificSubjects->groupBy('broad_subject_id');
            foreach ($broadSubjects as $bs) {
                $info->setCellValue('B' . $row, $bs->name);
                $info->getStyle('B' . $row)->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('002060');
                $info->getStyle('B' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E8EFFF');
                $info->getStyle('C' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E8EFFF');
                $row++;
                $subs = $specByBroad->get($bs->id, collect());
                foreach ($subs as $sub) {
                    $info->setCellValue('C' . $row, '  • ' . $sub->name);
                    $info->getStyle('C' . $row)->getFont()->setSize(9)->getColor()->setRGB('374151');
                    $info->getRowDimension($row)->setRowHeight(18);
                    $row++;
                }
            }
        }

        $book->setActiveSheetIndexByName('Template');

        return $book;
    }
}
