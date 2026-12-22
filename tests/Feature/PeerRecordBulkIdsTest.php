<?php

namespace Tests\Feature;

use App\Models\PeerRecord;
use App\Models\User;
use App\Services\ImportSettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeerRecordBulkIdsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    /**
     * Insert many records in a few queries (more than PHP's default max_input_vars).
     *
     * @return array<int, int>
     */
    private function makeRecords(int $count, string $status = 'submitted'): array
    {
        $marker = 'bulk-' . bin2hex(random_bytes(4));
        $now = now();
        foreach (array_chunk(range(1, $count), 500) as $chunk) {
            PeerRecord::insert(array_map(fn (int $i) => [
                'year' => 2026, 'peer_type' => 'academic', 'first_name' => $marker, 'last_name' => (string) $i,
                'email' => "{$marker}-{$i}@university.edu", 'status' => $status, 'created_at' => $now, 'updated_at' => $now,
            ], $chunk));
        }

        return PeerRecord::query()->where('first_name', $marker)->orderBy('id')->pluck('id')->all();
    }

    public function test_bulk_status_accepts_csv_with_more_than_1000_ids(): void
    {
        $ids = $this->makeRecords(1100);

        $this->actingAs($this->admin())->post(route('peer-records.bulk-status', 'academic'), [
            'ids_csv' => implode(',', $ids),
            'status' => 'validated',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(1100, PeerRecord::query()->whereIn('id', $ids)->where('status', 'validated')->count());
    }

    public function test_bulk_status_still_accepts_ids_array_and_validates_csv(): void
    {
        $ids = $this->makeRecords(3);

        $this->actingAs($this->admin())->post(route('peer-records.bulk-status', 'academic'), [
            'ids' => $ids, 'status' => 'validated',
        ])->assertSessionHasNoErrors();
        $this->assertSame(3, PeerRecord::query()->whereIn('id', $ids)->where('status', 'validated')->count());

        $this->actingAs($this->admin())->post(route('peer-records.bulk-status', 'academic'), [
            'ids_csv' => $ids[0] . ',abc', 'status' => 'draft',
        ])->assertSessionHasErrors('ids.1');
        $this->actingAs($this->admin())->post(route('peer-records.bulk-status', 'academic'), [
            'ids_csv' => '', 'status' => 'draft',
        ])->assertSessionHasErrors('ids');
        $this->assertSame(0, PeerRecord::query()->whereIn('id', $ids)->where('status', 'draft')->count());
    }

    public function test_bulk_delete_accepts_csv_with_more_than_1000_ids(): void
    {
        $ids = $this->makeRecords(1100);

        $this->actingAs($this->admin())->post(route('peer-records.bulk-delete', 'academic'), [
            'ids_csv' => implode(',', $ids),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(0, PeerRecord::query()->whereIn('id', $ids)->count());
    }

    public function test_bulk_delete_still_accepts_ids_array(): void
    {
        $ids = $this->makeRecords(2);

        $this->actingAs($this->admin())->post(route('peer-records.bulk-delete', 'academic'), ['ids' => $ids])
            ->assertSessionHasNoErrors();

        $this->assertSame(0, PeerRecord::query()->whereIn('id', $ids)->count());
    }

    public function test_edit_multiple_accepts_csv_ids_and_ids_array(): void
    {
        ImportSettingService::setEnabled('internal_academic_multiple', true);
        $ids = $this->makeRecords(3);
        $admin = $this->admin();
        $order = [$ids[2], $ids[0], $ids[1]];

        $this->actingAs($admin)->get(route('peer-records.edit-multiple', ['peerType' => 'academic', 'ids' => implode(',', $order)]))
            ->assertOk()
            ->assertViewHas('rows', fn (array $rows) => array_column($rows, 'id') === $order);

        $this->actingAs($admin)->get(route('peer-records.edit-multiple', ['peerType' => 'academic', 'ids' => $order]))
            ->assertOk()
            ->assertViewHas('rows', fn (array $rows) => array_column($rows, 'id') === $order);
    }

    public function test_index_page_submits_ids_as_one_csv_field(): void
    {
        $this->actingAs($this->admin())->get(route('peer-records.index', 'academic'))
            ->assertOk()
            ->assertSee("name = 'ids_csv'", false)
            ->assertSee('const MAX_GET_IDS = 1000;', false)
            ->assertDontSee("input.name = 'ids[]'", false);
    }

    public function test_compose_accepts_csv_ids(): void
    {
        $ids = $this->makeRecords(1100);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('emails.compose', ['ids' => implode(',', $ids)]))
            ->assertOk()
            ->assertViewHas('selectedIds', $ids);

        $this->actingAs($admin)->get(route('emails.compose', ['ids' => array_slice($ids, 0, 2)]))
            ->assertViewHas('selectedIds', array_slice($ids, 0, 2));
        $this->actingAs($admin)->get(route('emails.compose', ['recipient_ids' => $ids[0] . ',' . $ids[1]]))
            ->assertViewHas('selectedIds', array_slice($ids, 0, 2));
    }
}
