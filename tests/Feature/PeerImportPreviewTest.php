<?php

namespace Tests\Feature;

use App\Exceptions\UnreadableImportFileException;
use App\Models\User;
use App\Services\PeerImportPreviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PeerImportPreviewTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('peerHeaders')]
    public function test_preview_finds_data_after_lookup_even_when_instructions_are_active(string $peerType, array $headers): void
    {
        Storage::fake('local');
        $book = new Spreadsheet();
        $lookup = $book->getActiveSheet()->setTitle('Lookup');
        $lookup->setCellValue('A1', $peerType);
        $lookup->setSheetState(Worksheet::SHEETSTATE_VERYHIDDEN);
        $data = $book->createSheet()->setTitle('Template');
        $data->fromArray($headers, null, 'A5');
        $data->fromArray([2026, $peerType, 'Preview Person', 'Example University', 'Engineering'], null, 'A6');
        $instructions = $book->createSheet()->setTitle('Petunjuk');
        $instructions->setCellValue('A1', 'Fill in the Template worksheet.');
        $book->setActiveSheetIndex(2);
        Storage::disk('local')->put('preview.xlsx', '');
        (new Xlsx($book))->save(Storage::disk('local')->path('preview.xlsx'));
        $book->disconnectWorksheets();

        $preview = (new PeerImportPreviewService())->preview(
            'preview.xlsx', $peerType, new User(['role' => 'super_admin']), 2026
        );

        $this->assertSame(1, $preview['total']);
        $this->assertSame(1, $preview['invalid']);
        $this->assertSame(6, $preview['rows'][0]['row']);
        $this->assertSame('Preview Person', $preview['rows'][0]['data']['first_name']);
        $this->assertNotEmpty($preview['rows'][0]['errors']);
    }

    public static function peerHeaders(): array
    {
        return [
            'academic Indonesian' => ['academic', ['Tahun *', 'Jenis Peer *', 'Nama Depan *', 'Institusi *', 'Bidang Umum *']],
            'employer English' => ['employer', ['Year *', 'Peer Type *', 'First Name *', 'Company *', 'Position *']],
        ];
    }

    public function test_unrecognized_headers_are_rejected_instead_of_showing_an_empty_preview(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('lookup.csv', "Title,Country\nProf.,Indonesia\n");

        $this->expectException(UnreadableImportFileException::class);

        (new PeerImportPreviewService())->preview(
            'lookup.csv', 'academic', new User(['role' => 'super_admin']), 2026
        );
    }
}
