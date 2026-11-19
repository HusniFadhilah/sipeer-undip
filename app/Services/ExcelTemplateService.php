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
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExcelTemplateService
{
    private const ACADEMIC_LAST_COLUMN = 'S';
    private const EMPLOYER_LAST_COLUMN = 'T';
    private const HEADER_ROW = 5;
    private const SAMPLE_ROW = 6;
    private const DATA_START_ROW = 7;
    private const EXPORT_DATA_START_ROW = 6;
    private const MAX_ROW = 506; // title rows(1-4) + header(5) + sample(6) + 500 data rows

    public function generate(string $peerType, ?iterable $records = null): Spreadsheet
    {
        $faculties      = Faculty::where('is_active', true)->orderBy('code')->get();
        $broadSubjects  = BroadSubject::ofType($peerType)->where('is_active', true)->orderBy('sort_order')->get();
        $specificSubjects = SpecificSubject::ofType($peerType)->where('is_active', true)
            ->with('broadSubject')
            ->orderBy('broad_subject_id')
            ->orderBy('sort_order')
            ->get();
        $countries   = Country::where('is_active', true)->orderBy('name')->get();
        $territories = Territory::where('is_active', true)->orderBy('name')->get();
        $positions   = EmployerPosition::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $industries  = EmployerIndustry::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $jobTitles   = AcademicJobTitle::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $requiredMap = ImportColumnSetting::requiredMap(
            ImportColumnSetting::contextFor($peerType, 'excel')
        );
        $isRequired = fn(string $key): bool => (bool) ($requiredMap[$key] ?? true);
        $isExport = $records !== null;
        $titleLastColumn = $peerType === 'employer'
            ? ($isExport ? 'Y' : self::EMPLOYER_LAST_COLUMN)
            : ($isExport ? 'X' : self::ACADEMIC_LAST_COLUMN);

        $book = new Spreadsheet();
        $book->getProperties()
            ->setCreator('SIPEER UNDIP')
            ->setTitle(__('excel_template.doc_title', ['type' => ucfirst($peerType)]))
            ->setSubject(__('excel_template.doc_subject'))
            ->setDescription(__('excel_template.doc_description'));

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

        // "Other" is appended as a template-only sentinel (not persisted to the master
        // table) so users can pick it from the dropdown, matching the manual-entry form's
        // Position/Industry/Job Title "Other" convention (see PeerRecordController).
        $positionCol = Coordinate::stringFromColumnIndex(8 + $broadCount + 3 + $countryCount);
        $positionCount = $positions->count();
        foreach ($positions as $i => $position) {
            $lk->setCellValue($positionCol . ($i + 1), $position->name);
        }
        $lk->setCellValue($positionCol . ($positionCount + 1), 'Other');
        $positionListLastRow = $positionCount + 1;

        $industryCol = Coordinate::stringFromColumnIndex(9 + $broadCount + 3 + $countryCount);
        $industryCount = $industries->count();
        foreach ($industries as $i => $industry) {
            $lk->setCellValue($industryCol . ($i + 1), $industry->name);
        }
        $lk->setCellValue($industryCol . ($industryCount + 1), 'Other');
        $industryListLastRow = $industryCount + 1;

        $jobTitleCol = Coordinate::stringFromColumnIndex(10 + $broadCount + 3 + $countryCount);
        $jobTitleCount = $jobTitles->count();
        foreach ($jobTitles as $i => $jobTitle) {
            $lk->setCellValue($jobTitleCol . ($i + 1), $jobTitle->name);
        }
        $lk->setCellValue($jobTitleCol . ($jobTitleCount + 1), 'Other');
        $jobTitleListLastRow = $jobTitleCount + 1;

        /* ─────────────────────────────────────────────────────
         |  SHEET 2: Template (main data entry)
         ───────────────────────────────────────────────────── */
        $templateSheetName = __('excel_template.sheet_name_template');
        $ws = $book->createSheet()->setTitle($templateSheetName);
        $book->setActiveSheetIndexByName($templateSheetName);
        $ws->getTabColor()->setRGB('F37021');
        $ws->getDefaultRowDimension()->setRowHeight(20);

        $peerTypeLabel = ucfirst($peerType) . ' Peer';
        $documentLabel = $isExport
            ? __('excel_template.template_export_label', ['label' => $peerTypeLabel])
            : __('excel_template.template_upload_label', ['label' => $peerTypeLabel]);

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
        $ws->setCellValue('D2', __('excel_template.kop_system_name'));
        $ws->setCellValue('D3', $documentLabel);
        $ws->setCellValue('D4', $isExport
            ? __('excel_template.export_subtitle', ['date' => date('Y-m-d H:i')])
            : __('excel_template.template_subtitle'));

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
            $drawing->setDescription(__('excel_template.logo_description'));
            $drawing->setPath($logoPath);
            $drawing->setHeight(48);
            $drawing->setCoordinates('A2');
            $drawing->setOffsetX(14);
            $drawing->setOffsetY(2);
            $drawing->setWorksheet($ws);
        }

        // ── Column definitions ─────────────────────────────
        // Header labels follow the app locale (reusing peer.* labels), matching
        // whatever the user sees on-screen elsewhere. PeerImportPreviewService's
        // normalizeHeader() carries an EN/ID alias table so uploads parse correctly
        // regardless of which locale generated the downloaded template.
        $otherSuffix = ' ' . __('peer.other');
        if ($peerType === 'employer') {
            $columns = [
                'A' => [__('peer.year'),        $isRequired('year'),       10],
                'B' => [__('peer.peer_type'),   $isRequired('peer_type'),  13],
                'C' => [__('peer.faculty'),     $isRequired('faculty'),    30],
                'D' => [__('peer.title'),       $isRequired('title'),      12],
                'E' => [__('peer.first_name'),  $isRequired('first_name'), 18],
                'F' => [__('peer.last_name'),   $isRequired('last_name'),  18],
                'G' => [__('peer.position'),    $isRequired('position'),   28],
                'H' => [__('peer.industry'),    $isRequired('industry'),   22],
                'I' => [__('peer.company'),     $isRequired('company'),    32],
                'J' => [__('peer.country'),     $isRequired('country'),    16],
                'K' => [__('peer.email'),       $isRequired('email'),      26],
                'L' => [__('peer.broad_subject'),     $isRequired('broad_subject'),    26],
                'M' => [__('peer.specific_subject'),  $isRequired('specific_subject'), 28],
                'N' => [__('peer.phone'),       $isRequired('phone'),      15],
                'O' => [__('peer.notes'),       $isRequired('notes'),      28],
                'P' => [__('peer.broad_subject') . $otherSuffix,    false, 26],
                'Q' => [__('peer.specific_subject') . $otherSuffix, false, 28],
                'R' => [__('peer.faculty_contact_person'), false,   22],
                'S' => [__('peer.position') . $otherSuffix,  false, 26],
                'T' => [__('peer.industry') . $otherSuffix,  false, 26],
            ];
            $titleLastColumn = $isExport ? 'Y' : self::EMPLOYER_LAST_COLUMN;
        } else {
            $columns = [
                'A' => [__('peer.year'),              $isRequired('year'),             10],
                'B' => [__('peer.peer_type'),         $isRequired('peer_type'),        13],
                'C' => [__('peer.faculty'),           $isRequired('faculty'),          30],
                'D' => [__('peer.title'),             $isRequired('title'),            12],
                'E' => [__('peer.first_name'),        $isRequired('first_name'),       18],
                'F' => [__('peer.last_name'),         $isRequired('last_name'),        18],
                'G' => [__('peer.job_title'),         $isRequired('job_title'),        28],
                'H' => [__('peer.department'),        $isRequired('department'),       22],
                'I' => [__('peer.institution'),       $isRequired('institution'),      32],
                'J' => [__('peer.country'),           $isRequired('country'),          20],
                'K' => [__('peer.email'),             $isRequired('email'),            26],
                'L' => [__('peer.broad_subject'),     $isRequired('broad_subject'),    26],
                'M' => [__('peer.specific_subject'),  $isRequired('specific_subject'), 28],
                'N' => [__('peer.phone'),             $isRequired('phone'),            15],
                'O' => [__('peer.notes'),             $isRequired('notes'),            28],
                'P' => [__('peer.broad_subject') . $otherSuffix,    false, 26],
                'Q' => [__('peer.specific_subject') . $otherSuffix, false, 28],
                'R' => [__('peer.faculty_contact_person'), false,   22],
                'S' => [__('peer.job_title') . $otherSuffix, false, 26],
            ];
            $titleLastColumn = $isExport ? 'X' : self::ACADEMIC_LAST_COLUMN;
        }

        if ($isExport) {
            $auditColumnStart = $peerType === 'employer' ? 21 : 20;
            $auditColumns = [
                __('peer.data_source'),
                __('peer.created_by'),
                __('peer.created_at'),
                __('peer.updated_by'),
                __('peer.updated_at'),
            ];

            foreach ($auditColumns as $offset => $label) {
                $column = Coordinate::stringFromColumnIndex($auditColumnStart + $offset);
                $columns[$column] = [$label, false, $offset === 0 ? 24 : 22];
            }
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

        // ── Comments on "Other" columns – hover hint on the header cell ──
        $otherColumnMainLabels = [
            'P' => __('peer.broad_subject'),
            'Q' => __('peer.specific_subject'),
        ];
        if ($peerType === 'employer') {
            $otherColumnMainLabels['S'] = __('peer.position');
            $otherColumnMainLabels['T'] = __('peer.industry');
        } else {
            $otherColumnMainLabels['S'] = __('peer.job_title');
        }
        foreach ($otherColumnMainLabels as $col => $mainLabel) {
            $comment = $ws->getComment($col . self::HEADER_ROW);
            $comment->getText()->createTextRun(
                __('excel_template.other_col_comment', ['column' => $mainLabel])
            );
            $comment->setWidth('220pt');
            $comment->setHeight('60pt');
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
                $ws->setCellValue("L{$sampleRow}", $firstBroad?->name ?? '');
                $ws->setCellValue("M{$sampleRow}", $firstSpec?->name ?? '');
                $ws->setCellValue("N{$sampleRow}", '+1-617-555-0100');
                $ws->setCellValue("O{$sampleRow}", __('excel_template.sample_row_note'));
                $ws->setCellValue("P{$sampleRow}", '');
                $ws->setCellValue("Q{$sampleRow}", '');
                $ws->setCellValue("R{$sampleRow}", '');
                $ws->setCellValue("S{$sampleRow}", '');
                $ws->setCellValue("T{$sampleRow}", '');
            } else {
                $ws->setCellValue("G{$sampleRow}", $firstJobTitle);
                $ws->setCellValue("H{$sampleRow}", 'Engineering Department');
                $ws->setCellValue("I{$sampleRow}", 'Massachusetts Institute of Technology');
                $ws->setCellValue("J{$sampleRow}", 'United States');
                $ws->setCellValue("K{$sampleRow}", 'john.doe@mit.edu');
                $ws->setCellValue("L{$sampleRow}", $firstBroad?->name ?? '');
                $ws->setCellValue("M{$sampleRow}", $firstSpec?->name ?? '');
                $ws->setCellValue("N{$sampleRow}", '+1-617-555-0100');
                $ws->setCellValue("O{$sampleRow}", __('excel_template.sample_row_note'));
                $ws->setCellValue("P{$sampleRow}", '');
                $ws->setCellValue("Q{$sampleRow}", '');
                $ws->setCellValue("R{$sampleRow}", '');
                $ws->setCellValue("S{$sampleRow}", '');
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
                        $record->broadSubjectDisplay(''),
                        $record->specificSubjectDisplay(''),
                        $record->phone,
                        $record->notes,
                        $record->broad_subject_other,
                        $record->specific_subject_other,
                        $record->faculty_contact_person,
                        $record->position_other,
                        $record->industry_other,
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
                        $record->broadSubjectDisplay(''),
                        $record->specificSubjectDisplay(''),
                        $record->phone,
                        $record->notes,
                        $record->broad_subject_other,
                        $record->specific_subject_other,
                        $record->faculty_contact_person,
                        $record->job_title_other,
                    ];
                }

                if ($isExport) {
                    array_push(
                        $rowData,
                        $record->dataSourceLabel(),
                        $record->createdByDisplayName(),
                        $record->created_at?->format('Y-m-d H:i:s'),
                        $record->hasBeenUpdated() ? $record->updatedByDisplayName() : '',
                        $record->hasBeenUpdated() ? $record->updated_at?->format('Y-m-d H:i:s') : ''
                    );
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
        $blockingValidationStyle = $records === null
            ? DataValidation::STYLE_WARNING
            : DataValidation::STYLE_STOP;

        // A: Year (integer 2000–2099)
        $ws->getDataValidation("A{$validationStartRow}:A{$lastRow}")
            ->setType(DataValidation::TYPE_WHOLE)
            ->setErrorStyle($blockingValidationStyle)
            ->setAllowBlank(!$isRequired('year'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)
            ->setPromptTitle(__('excel_template.dv_year_title'))
            ->setPrompt(__('excel_template.dv_year_prompt'))
            ->setErrorTitle(__('excel_template.dv_year_error_title'))
            ->setError(__('excel_template.dv_year_error'))
            ->setOperator(DataValidation::OPERATOR_BETWEEN)
            ->setFormula1('2000')->setFormula2('2099');

        // B: Peer Type (dropdown)
        $ws->getDataValidation("B{$validationStartRow}:B{$lastRow}")
            ->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle($blockingValidationStyle)
            ->setAllowBlank(!$isRequired('peer_type'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
            ->setPromptTitle(__('excel_template.dv_peer_type_title'))
            ->setPrompt(__('excel_template.dv_peer_type_prompt'))
            ->setErrorTitle(__('excel_template.dv_peer_type_error_title'))
            ->setError(__('excel_template.dv_peer_type_error'))
            ->setFormula1("Lookup!\$A\$1:\$A\${$peerTypeCount}");

        // C: Fakultas (dropdown)
        $ws->getDataValidation("C{$validationStartRow}:C{$lastRow}")
            ->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle($blockingValidationStyle)
            ->setAllowBlank(!$isRequired('faculty'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
            ->setPromptTitle(__('excel_template.dv_faculty_title'))
            ->setPrompt(__('excel_template.dv_faculty_prompt'))
            ->setErrorTitle(__('excel_template.dv_faculty_error_title'))
            ->setError(__('excel_template.dv_faculty_error'))
            ->setFormula1("Lookup!\$C\$1:\$C\${$facCount}");

        // D: Title (optional dropdown, warning only)
        $ws->getDataValidation("D{$validationStartRow}:D{$lastRow}")
            ->setType(DataValidation::TYPE_LIST)
            ->setErrorStyle($isRequired('title') ? $blockingValidationStyle : DataValidation::STYLE_INFORMATION)
            ->setAllowBlank(!$isRequired('title'))
            ->setShowInputMessage(true)->setShowErrorMessage($isRequired('title'))->setShowDropDown(true)
            ->setPromptTitle(__('peer.title') . ($isRequired('title') ? __('excel_template.required_suffix') : __('excel_template.optional_suffix')))
            ->setPrompt(__('excel_template.dv_title_prompt'))
            ->setFormula1("Lookup!\$B\$1:\$B\${$titleCount}");

        // E: First Name (required, min length 1)
        $ws->getDataValidation("E{$validationStartRow}:E{$lastRow}")
            ->setType(DataValidation::TYPE_TEXTLENGTH)
            ->setErrorStyle($blockingValidationStyle)
            ->setAllowBlank(!$isRequired('first_name'))
            ->setShowInputMessage(true)->setShowErrorMessage(true)
            ->setPromptTitle(__('excel_template.dv_first_name_title'))
            ->setPrompt(__('excel_template.dv_first_name_prompt'))
            ->setErrorTitle(__('excel_template.dv_first_name_error_title'))
            ->setError(__('excel_template.dv_first_name_error'))
            ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
            ->setFormula1('1');

        if ($peerType === 'employer') {
            // G: Position (required)
            $ws->getDataValidation("G{$validationStartRow}:G{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('position'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_position_title'))
                ->setPrompt(__('excel_template.dv_position_prompt'))
                ->setErrorTitle(__('excel_template.dv_position_error_title'))
                ->setError(__('excel_template.dv_position_error'))
                ->setFormula1("Lookup!\${$positionCol}\$1:\${$positionCol}\${$positionListLastRow}");

            // H: Industry (required)
            $ws->getDataValidation("H{$validationStartRow}:H{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('industry'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_industry_title'))
                ->setPrompt(__('excel_template.dv_industry_prompt'))
                ->setErrorTitle(__('excel_template.dv_industry_error_title'))
                ->setError(__('excel_template.dv_industry_error'))
                ->setFormula1("Lookup!\${$industryCol}\$1:\${$industryCol}\${$industryListLastRow}");

            // I: Company (required)
            $ws->getDataValidation("I{$validationStartRow}:I{$lastRow}")
                ->setType(DataValidation::TYPE_TEXTLENGTH)
                ->setErrorStyle($blockingValidationStyle)
                ->setAllowBlank(false)
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle(__('excel_template.dv_company_title'))
                ->setPrompt(__('excel_template.dv_company_prompt'))
                ->setErrorTitle(__('excel_template.dv_company_error_title'))
                ->setError(__('excel_template.dv_company_error'))
                ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
                ->setFormula1('1');

            // J: Country
            $ws->getDataValidation("J{$validationStartRow}:J{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('country'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('peer.country') . ($isRequired('country') ? __('excel_template.required_suffix') : __('excel_template.optional_suffix')))
                ->setPrompt(__('excel_template.dv_country_employer_prompt'))
                ->setErrorTitle(__('excel_template.dv_country_error_title'))
                ->setError(__('excel_template.dv_country_error'))
                ->setFormula1("Lookup!\${$countryCol}\$1:\${$countryCol}\${$countryCount}");

            // K: Email
            $ws->getDataValidation("K{$validationStartRow}:K{$lastRow}")
                ->setType(DataValidation::TYPE_CUSTOM)
                ->setErrorStyle($isRequired('email') ? $blockingValidationStyle : DataValidation::STYLE_WARNING)
                ->setAllowBlank(!$isRequired('email'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle(__('peer.email') . ($isRequired('email') ? __('excel_template.required_suffix') : __('excel_template.optional_suffix')))
                ->setPrompt(__('excel_template.dv_email_employer_prompt'))
                ->setErrorTitle(__('excel_template.dv_email_error_title'))
                ->setError(__('excel_template.dv_email_employer_error'))
                ->setFormula1($isRequired('email')
                    ? "AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5)"
                    : "OR(LEN(K{$validationStartRow})=0,AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5))");

            // L: Broad Subject (dropdown)
            $ws->getDataValidation("L{$validationStartRow}:L{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_WARNING)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_broad_subject_title'))
                ->setPrompt(__('excel_template.dv_broad_subject_prompt'))
                ->setErrorTitle(__('excel_template.dv_broad_subject_error_title'))
                ->setError(__('excel_template.dv_broad_subject_error'))
                ->setFormula1("Lookup!\$D\$1:\$D\${$broadCount}");

            // M: Specific Subject (dropdown)
            $ws->getDataValidation("M{$validationStartRow}:M{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_WARNING)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_specific_subject_title'))
                ->setPrompt(__('excel_template.dv_specific_subject_prompt'))
                ->setErrorTitle(__('excel_template.dv_specific_subject_error_title'))
                ->setError(__('excel_template.dv_specific_subject_error'))
                ->setFormula1("INDIRECT(VLOOKUP(\$L{$validationStartRow},Lookup!\$F\$1:\$G\${$broadCount},2,FALSE))");

            // P: Broad Subject Other
            $ws->getDataValidation("P{$validationStartRow}:P{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_broad_subject_other_title'))
                ->setPrompt(__('excel_template.dv_broad_subject_other_prompt'));

            // Q: Specific Subject Other
            $ws->getDataValidation("Q{$validationStartRow}:Q{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_specific_subject_other_title'))
                ->setPrompt(__('excel_template.dv_specific_subject_other_prompt'));

            // S: Position Other (fill only when Position = "Other")
            $ws->getDataValidation("S{$validationStartRow}:S{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_position_other_title'))
                ->setPrompt(__('excel_template.dv_position_other_prompt'));

            // T: Industry Other (fill only when Industry = "Other")
            $ws->getDataValidation("T{$validationStartRow}:T{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_industry_other_title'))
                ->setPrompt(__('excel_template.dv_industry_other_prompt'));
        } else {
            // G: Job Title (required)
            $ws->getDataValidation("G{$validationStartRow}:G{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('job_title'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_job_title_title'))
                ->setPrompt(__('excel_template.dv_job_title_prompt'))
                ->setErrorTitle(__('excel_template.dv_job_title_error_title'))
                ->setError(__('excel_template.dv_job_title_error'))
                ->setFormula1("Lookup!\${$jobTitleCol}\$1:\${$jobTitleCol}\${$jobTitleListLastRow}");

            // I: Institution (required)
            $ws->getDataValidation("I{$validationStartRow}:I{$lastRow}")
                ->setType(DataValidation::TYPE_TEXTLENGTH)
                ->setErrorStyle($blockingValidationStyle)
                ->setAllowBlank(!$isRequired('institution'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle(__('excel_template.dv_institution_title'))
                ->setPrompt(__('excel_template.dv_institution_prompt'))
                ->setErrorTitle(__('excel_template.dv_institution_error_title'))
                ->setError(__('excel_template.dv_institution_error'))
                ->setOperator(DataValidation::OPERATOR_GREATERTHANOREQUAL)
                ->setFormula1('1');

            // J: Country (text field, optional dropdown)
            $ws->getDataValidation("J{$validationStartRow}:J{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_INFORMATION)
                ->setAllowBlank(!$isRequired('country'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('peer.country') . ($isRequired('country') ? __('excel_template.required_suffix') : __('excel_template.optional_suffix')))
                ->setPrompt(__('excel_template.dv_country_academic_prompt'))
                ->setErrorTitle(__('excel_template.dv_country_error_title'))
                ->setError(__('excel_template.dv_country_academic_error'))
                ->setFormula1("Lookup!\${$countryCol}\$1:\${$countryCol}\${$countryCount}");

            // K: Email (optional, format warning)
            $ws->getDataValidation("K{$validationStartRow}:K{$lastRow}")
                ->setType(DataValidation::TYPE_CUSTOM)
                ->setErrorStyle($isRequired('email') ? $blockingValidationStyle : DataValidation::STYLE_WARNING)
                ->setAllowBlank(!$isRequired('email'))
                ->setShowInputMessage(true)->setShowErrorMessage(true)
                ->setPromptTitle(__('peer.email') . ($isRequired('email') ? __('excel_template.required_suffix') : __('excel_template.optional_suffix')))
                ->setPrompt(__('excel_template.dv_email_academic_prompt'))
                ->setErrorTitle(__('excel_template.dv_email_error_title'))
                ->setError(__('excel_template.dv_email_academic_error'))
                ->setFormula1($isRequired('email')
                    ? "AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5)"
                    : "OR(LEN(K{$validationStartRow})=0,AND(ISNUMBER(FIND(\"@\",K{$validationStartRow})),ISNUMBER(FIND(\".\",K{$validationStartRow},FIND(\"@\",K{$validationStartRow})+1)),LEN(K{$validationStartRow})>5))");

            // L: Broad Subject (dropdown)
            $ws->getDataValidation("L{$validationStartRow}:L{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_WARNING)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_broad_subject_title'))
                ->setPrompt(__('excel_template.dv_broad_subject_prompt'))
                ->setErrorTitle(__('excel_template.dv_broad_subject_error_title'))
                ->setError(__('excel_template.dv_broad_subject_error'))
                ->setFormula1("Lookup!\$D\$1:\$D\${$broadCount}");

            // M: Specific Subject (dropdown)
            $ws->getDataValidation("M{$validationStartRow}:M{$lastRow}")
                ->setType(DataValidation::TYPE_LIST)
                ->setErrorStyle(DataValidation::STYLE_WARNING)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(true)->setShowDropDown(true)
                ->setPromptTitle(__('excel_template.dv_specific_subject_title'))
                ->setPrompt(__('excel_template.dv_specific_subject_prompt'))
                ->setErrorTitle(__('excel_template.dv_specific_subject_error_title'))
                ->setError(__('excel_template.dv_specific_subject_error'))
                ->setFormula1("INDIRECT(VLOOKUP(\$L{$validationStartRow},Lookup!\$F\$1:\$G\${$broadCount},2,FALSE))");

            // P: Broad Subject Other
            $ws->getDataValidation("P{$validationStartRow}:P{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_broad_subject_other_title'))
                ->setPrompt(__('excel_template.dv_broad_subject_other_prompt'));

            // Q: Specific Subject Other
            $ws->getDataValidation("Q{$validationStartRow}:Q{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_specific_subject_other_title'))
                ->setPrompt(__('excel_template.dv_specific_subject_other_prompt'));

            // S: Job Title Other (fill only when Job Title = "Other")
            $ws->getDataValidation("S{$validationStartRow}:S{$lastRow}")
                ->setType(DataValidation::TYPE_NONE)
                ->setAllowBlank(true)
                ->setShowInputMessage(true)->setShowErrorMessage(false)
                ->setPromptTitle(__('excel_template.dv_job_title_other_title'))
                ->setPrompt(__('excel_template.dv_job_title_other_prompt'));
        } // end peerType branch

        // Text hint columns
        if ($peerType === 'employer') {
            $textHints = [
                'F' => ['last_name', __('peer.last_name'), __('excel_template.dv_last_name_msg')],
                'N' => ['phone', __('peer.phone'), __('excel_template.dv_phone_msg')],
                'O' => ['notes', __('peer.notes'), __('excel_template.dv_notes_msg')],
                'R' => ['faculty_contact_person', __('peer.faculty_contact_person'), __('excel_template.dv_faculty_contact_msg')],
            ];
        } else {
            $textHints = [
                'F' => ['last_name', __('peer.last_name'), __('excel_template.dv_last_name_msg')],
                'H' => ['department', __('peer.department'), __('excel_template.dv_department_msg')],
                'N' => ['phone', __('peer.phone'), __('excel_template.dv_phone_msg')],
                'O' => ['notes', __('peer.notes'), __('excel_template.dv_notes_msg')],
                'R' => ['faculty_contact_person', __('peer.faculty_contact_person'), __('excel_template.dv_faculty_contact_msg')],
            ];
        }
        foreach ($textHints as $col => [$key, $label, $msg]) {
            $validation = $ws->getDataValidation("{$col}{$validationStartRow}:{$col}{$lastRow}")
                ->setAllowBlank(!$isRequired($key))
                ->setShowInputMessage(true)
                ->setPromptTitle($label . ($isRequired($key) ? __('excel_template.required_suffix') : __('excel_template.optional_suffix')))
                ->setPrompt($msg);

            if ($isRequired($key)) {
                $validation->setType(DataValidation::TYPE_TEXTLENGTH)
                    ->setErrorStyle($blockingValidationStyle)
                    ->setShowErrorMessage(true)
                    ->setErrorTitle($label . __('excel_template.empty_suffix'))
                    ->setError($label . __('excel_template.required_message_suffix'))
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
        $info = $book->createSheet()->setTitle(__('excel_template.sheet_name_instructions'));
        $info->getTabColor()->setRGB('002060');
        $info->getColumnDimension('A')->setWidth(5);
        $info->getColumnDimension('B')->setWidth(32);
        $info->getColumnDimension('C')->setWidth(55);

        // Title
        $info->setCellValue('B1', __('excel_template.info_title'));
        $info->getStyle('B1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('002060');
        $info->getStyle('B1:C1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E8EFFF');
        $info->getRowDimension(1)->setRowHeight(28);
        $info->mergeCells('B1:C1');
        $info->getStyle('B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);

        // Subtitle
        $info->setCellValue('B2', __('excel_template.info_subtitle', ['label' => ucfirst($peerType) . ' Peer']));
        $info->getStyle('B2')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('6B7280');
        $info->mergeCells('B2:C2');

        // Section: Umum
        $info->setCellValue('B4', __('excel_template.section_general'));
        $info->getStyle('B4')->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('F37021');
        $info->mergeCells('B4:C4');

        if ($peerType === 'employer') {
            $generalRules = [
                [__('excel_template.rule_active_sheet_label'), __('excel_template.rule_active_sheet_val')],
                [__('excel_template.rule_data_row_label'), __('excel_template.rule_data_row_val')],
                [__('excel_template.rule_required_col_label'), collect($columns)->filter(fn($column) => $column[1])->map(fn($column) => $column[0])->implode(', ')],
                [__('excel_template.rule_dropdown_label'), __('excel_template.rule_dropdown_val_employer')],
                [__('excel_template.rule_subject_match_label'), __('excel_template.rule_subject_match_val')],
                [__('excel_template.rule_other_cols_label'), __('excel_template.rule_other_cols_val')],
                [__('excel_template.rule_position_industry_other_label'), __('excel_template.rule_position_industry_other_val')],
                [__('excel_template.rule_file_format_label'), __('excel_template.rule_file_format_val')],
                [__('excel_template.rule_row_limit_label'), __('excel_template.rule_row_limit_val')],
            ];
        } else {
            $generalRules = [
                [__('excel_template.rule_active_sheet_label'), __('excel_template.rule_active_sheet_val')],
                [__('excel_template.rule_data_row_label'), __('excel_template.rule_data_row_val')],
                [__('excel_template.rule_required_col_label'), collect($columns)->filter(fn($column) => $column[1])->map(fn($column) => $column[0])->implode(', ')],
                [__('excel_template.rule_dropdown_label'), __('excel_template.rule_dropdown_val_academic')],
                [__('excel_template.rule_subject_match_label'), __('excel_template.rule_subject_match_val')],
                [__('excel_template.rule_other_cols_label'), __('excel_template.rule_other_cols_val')],
                [__('excel_template.rule_job_title_other_label'), __('excel_template.rule_job_title_other_val')],
                [__('excel_template.rule_file_format_label'), __('excel_template.rule_file_format_val')],
                [__('excel_template.rule_row_limit_label'), __('excel_template.rule_row_limit_val')],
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
        $info->setCellValue('B' . $row, __('excel_template.section_validation'));
        $info->getStyle('B' . $row)->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('F37021');
        $info->mergeCells("B{$row}:C{$row}");
        $row++;

        if ($peerType === 'employer') {
            $importErrors = [
                [__('excel_template.val_ok'), __('excel_template.val_ok_desc')],
                [__('excel_template.val_year_invalid'), __('excel_template.val_year_invalid_desc')],
                [__('excel_template.val_first_name_empty'), __('excel_template.val_first_name_empty_desc')],
                [__('excel_template.val_position_empty'), __('excel_template.val_position_empty_desc')],
                [__('excel_template.val_industry_empty'), __('excel_template.val_industry_empty_desc')],
                [__('excel_template.val_company_empty'), __('excel_template.val_company_empty_desc')],
                [__('excel_template.val_position_other_empty'), __('excel_template.val_position_other_empty_desc')],
                [__('excel_template.val_industry_other_empty'), __('excel_template.val_industry_other_empty_desc')],
                [__('excel_template.val_faculty_not_found'), __('excel_template.val_faculty_not_found_desc')],
                [__('excel_template.val_broad_subject_not_found'), __('excel_template.val_broad_subject_not_found_desc')],
                [__('excel_template.val_specific_subject_mismatch'), __('excel_template.val_specific_subject_mismatch_desc')],
                [__('excel_template.val_duplicate'), __('excel_template.val_duplicate_desc')],
            ];
        } else {
            $importErrors = [
                [__('excel_template.val_ok'), __('excel_template.val_ok_desc')],
                [__('excel_template.val_year_invalid'), __('excel_template.val_year_invalid_desc')],
                [__('excel_template.val_first_name_empty'), __('excel_template.val_first_name_empty_desc')],
                [__('excel_template.val_job_title_empty'), __('excel_template.val_job_title_empty_desc')],
                [__('excel_template.val_job_title_other_empty'), __('excel_template.val_job_title_other_empty_desc')],
                [__('excel_template.val_institution_empty'), __('excel_template.val_institution_empty_desc')],
                [__('excel_template.val_faculty_not_found'), __('excel_template.val_faculty_not_found_desc')],
                [__('excel_template.val_broad_subject_not_found'), __('excel_template.val_broad_subject_not_found_desc')],
                [__('excel_template.val_specific_subject_mismatch'), __('excel_template.val_specific_subject_mismatch_desc')],
                [__('excel_template.val_duplicate'), __('excel_template.val_duplicate_desc')],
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

        if (in_array($peerType, ['academic', 'employer'])) {
            // Section: Broad → Specific mapping
            $row++;
            $info->setCellValue('B' . $row, __('excel_template.section_subject_list'));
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

        // ── Sheet protection: lock everything except the data-entry area ──
        // Default cell lock is "inherit" (= locked once sheet protection is on),
        // so only the input range needs explicit unlocking.
        $editableStartRow = $records === null ? self::DATA_START_ROW : self::EXPORT_DATA_START_ROW;
        $editableEndRow = max(self::MAX_ROW, $lastDataRow ?? $editableStartRow);
        // Limit the unlocked cells to the actual table columns. Styling through XFD
        // creates millions of styled cells and makes XLSX generation consume excessive memory.
        $unlockRange = "A{$editableStartRow}:{$titleLastColumn}{$editableEndRow}";
        $ws->getStyle($unlockRange)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);

        $ws->getProtection()->setSheet(true);
        $ws->getProtection()->setFormatCells(false);
        $ws->getProtection()->setFormatColumns(false);
        $ws->getProtection()->setFormatRows(false);
        $ws->getProtection()->setSelectLockedCells(false);
        $ws->getProtection()->setSelectUnlockedCells(false);
        // insert/delete rows & columns, sorting and autofilter stay locked (defaults)
        // so column order — which the validation formulas and import matcher rely on — can't shift.

        $lk->getProtection()->setSheet(true);
        $info->getProtection()->setSheet(true);

        $book->setActiveSheetIndexByName($templateSheetName);

        return $book;
    }
}
