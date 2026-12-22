<?php

namespace Tests\Feature;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PeerRecordDatatableSubjectsTest extends TestCase
{
    use RefreshDatabase;

    private const BROAD_CELL = 11;

    private const SPECIFIC_CELL = 12;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    /** @return array{0: array<int, BroadSubject>, 1: array<int, SpecificSubject>} */
    private function subjects(): array
    {
        $tag = bin2hex(random_bytes(3));
        $broad = [
            BroadSubject::create(['name' => "Zeta & Co {$tag}", 'sort_order' => 3, 'is_active' => true]),
            BroadSubject::create(['name' => "Alpha {$tag}", 'sort_order' => 1, 'is_active' => true]),
            BroadSubject::create(['name' => "Mid <b> {$tag}", 'sort_order' => 2, 'is_active' => true]),
            BroadSubject::create(['name' => "Tie {$tag}", 'sort_order' => 2, 'is_active' => true]),
        ];
        $specific = [
            SpecificSubject::create(['broad_subject_id' => $broad[0]->id, 'name' => "Spec B {$tag}", 'sort_order' => 2, 'is_active' => true]),
            SpecificSubject::create(['broad_subject_id' => $broad[1]->id, 'name' => "Spec A {$tag}", 'sort_order' => 1, 'is_active' => true]),
        ];

        return [$broad, $specific];
    }

    private function datatable(User $user, string $marker, int $length = 100): array
    {
        return $this->actingAs($user)->getJson(route('peer-records.datatable', [
            'peerType' => 'academic', 'draw' => 1, 'start' => 0, 'length' => $length,
            'search' => ['value' => $marker],
        ]))->assertOk()->json('data');
    }

    private function rowFor(array $data, PeerRecord $record): array
    {
        foreach ($data as $row) {
            if (str_contains($row[0], 'data-id="' . $record->id . '"')) {
                return $row;
            }
        }
        $this->fail("Row for record {$record->id} not found.");
    }

    public function test_subject_cells_render_names_in_sort_order_with_other_text(): void
    {
        [$broad, $specific] = $this->subjects();
        $faculty = Faculty::create(['code' => 'FDT', 'name' => 'Fakultas DT', 'is_active' => true]);
        $marker = 'dtsubj' . bin2hex(random_bytes(3));
        $base = ['year' => 2026, 'peer_type' => 'academic', 'faculty_id' => $faculty->id, 'first_name' => $marker, 'status' => 'draft'];

        $multi = PeerRecord::create($base + [
            'last_name' => 'Multi',
            'broad_subject_id' => $broad[0]->id,
            'broad_subject_ids' => [$broad[0]->id, $broad[2]->id, $broad[1]->id, $broad[3]->id, 999999, $broad[1]->id],
            'broad_subject_other' => 'Other <i>broad</i>',
            'specific_subject_ids' => [$specific[0]->id, $specific[1]->id],
        ]);
        $legacy = PeerRecord::create($base + [
            'last_name' => 'Legacy',
            'broad_subject_id' => $broad[1]->id,
            'specific_subject_id' => $specific[0]->id,
            'specific_subject_other' => 'Extra',
        ]);
        $empty = PeerRecord::create($base + ['last_name' => 'Empty']);
        $otherOnly = PeerRecord::create($base + ['last_name' => 'OtherOnly', 'broad_subject_other' => 'Just other']);
        $unknownIds = PeerRecord::create($base + ['last_name' => 'Unknown', 'broad_subject_ids' => [999998]]);

        $data = $this->datatable($this->admin(), $marker);

        $row = $this->rowFor($data, $multi);
        $this->assertSame(e(implode(', ', [$broad[1]->name, $broad[2]->name, $broad[3]->name, $broad[0]->name, 'Other <i>broad</i>'])), $row[self::BROAD_CELL]);
        $this->assertSame(e($specific[1]->name . ', ' . $specific[0]->name), $row[self::SPECIFIC_CELL]);

        $row = $this->rowFor($data, $legacy);
        $this->assertSame(e($broad[1]->name), $row[self::BROAD_CELL]);
        $this->assertSame(e($specific[0]->name . ', Extra'), $row[self::SPECIFIC_CELL]);

        $row = $this->rowFor($data, $empty);
        $this->assertSame('', $row[self::BROAD_CELL]);
        $this->assertSame('', $row[self::SPECIFIC_CELL]);

        $this->assertSame('Just other', $this->rowFor($data, $otherOnly)[self::BROAD_CELL]);
        $this->assertSame('', $this->rowFor($data, $unknownIds)[self::BROAD_CELL]);
    }

    public function test_subject_lookup_queries_do_not_grow_with_page_size(): void
    {
        [$broad, $specific] = $this->subjects();
        $admin = $this->admin();

        $count = function (int $rows) use ($broad, $specific, $admin): int {
            $marker = 'dtq' . $rows . bin2hex(random_bytes(3));
            for ($i = 0; $i < $rows; $i++) {
                PeerRecord::create([
                    'year' => 2026, 'peer_type' => 'academic', 'first_name' => $marker, 'last_name' => (string) $i, 'status' => 'draft',
                    'broad_subject_ids' => [$broad[0]->id, $broad[1]->id],
                    'specific_subject_ids' => [$specific[0]->id, $specific[1]->id],
                ]);
            }

            DB::flushQueryLog();
            DB::enableQueryLog();
            $data = $this->datatable($admin, $marker);
            DB::disableQueryLog();
            $this->assertCount($rows, $data);

            return count(DB::getQueryLog());
        };

        $small = $count(3);
        $large = $count(30);

        $this->assertSame($small, $large, "Query count grew with page size ({$small} vs {$large}).");
    }
}
