<?php

namespace Tests\Feature;

use App\Models\BroadSubject;
use App\Models\Country;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\Territory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SipeerAccessTest extends TestCase
{
    use RefreshDatabase;

    private Faculty $facultyA;
    private Faculty $facultyB;
    private User $facultyUserA;
    private User $facultyUserB;
    private User $adminUser;
    private BroadSubject $broad;
    private SpecificSubject $specific;

    protected function setUp(): void
    {
        parent::setUp();

        $this->facultyA = Faculty::create(['code' => 'FTA', 'name' => 'Fakultas A', 'is_active' => true]);
        $this->facultyB = Faculty::create(['code' => 'FTB', 'name' => 'Fakultas B', 'is_active' => true]);

        $this->facultyUserA = User::create([
            'name' => 'User A', 'email' => 'usera@test.com',
            'password' => Hash::make('password'), 'role' => 'faculty',
            'faculty_id' => $this->facultyA->id, 'is_active' => true,
        ]);

        $this->facultyUserB = User::create([
            'name' => 'User B', 'email' => 'userb@test.com',
            'password' => Hash::make('password'), 'role' => 'faculty',
            'faculty_id' => $this->facultyB->id, 'is_active' => true,
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin', 'email' => 'admin@test.com',
            'password' => Hash::make('password'), 'role' => 'admin',
            'is_active' => true,
        ]);

        $this->broad = BroadSubject::create(['name' => 'Engineering', 'sort_order' => 1, 'is_active' => true]);
        $this->specific = SpecificSubject::create([
            'broad_subject_id' => $this->broad->id, 'name' => 'CS', 'sort_order' => 1, 'is_active' => true,
        ]);
    }

    private function createPeerRecord(Faculty $faculty, string $status = 'draft', array $attributes = []): PeerRecord
    {
        return PeerRecord::create(array_merge([
            'faculty_id' => $faculty->id,
            'source_faculty_id' => $faculty->id,
            'year' => 2026,
            'peer_type' => 'academic',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'full_name' => 'John Doe',
            'job_title' => 'Professor',
            'institution' => 'MIT',
            'broad_subject_id' => $this->broad->id,
            'specific_subject_id' => $this->specific->id,
            'status' => $status,
        ], $attributes));
    }

    public function test_faculty_cannot_see_other_faculty_data(): void
    {
        $recordA = $this->createPeerRecord($this->facultyA);
        $this->createPeerRecord($this->facultyB);

        $response = $this->actingAs($this->facultyUserA)
            ->get(route('peer-records.index', 'academic'));

        $response->assertOk();

        $dataResponse = $this->actingAs($this->facultyUserA)
            ->getJson(route('peer-records.datatable', [
                'peerType' => 'academic',
                'draw' => 1,
                'start' => 0,
                'length' => 25,
            ]));

        $dataResponse->assertOk();
        $dataResponse->assertJsonPath('recordsFiltered', 1);
        $this->assertStringContainsString($recordA->first_name, $dataResponse->getContent());
        $this->assertStringNotContainsString('userb@test.com', $dataResponse->getContent());
    }

    public function test_admin_can_see_all_data(): void
    {
        $this->createPeerRecord($this->facultyA);
        $this->createPeerRecord($this->facultyB);

        $response = $this->actingAs($this->adminUser)
            ->get(route('peer-records.index', 'academic'));

        $response->assertOk();
        $this->assertEquals(2, PeerRecord::count());
    }

    public function test_faculty_cannot_edit_locked_record(): void
    {
        $record = $this->createPeerRecord($this->facultyA, 'locked');

        $response = $this->actingAs($this->facultyUserA)
            ->put(route('peer-records.update', ['academic', $record]), [
                'peer_type' => 'academic',
                'year' => 2026,
                'source_faculty_id' => $this->facultyA->id,
                'first_name' => 'Jane',
                'job_title' => 'Dr',
                'institution' => 'MIT',
                'broad_subject_id' => $this->broad->id,
                'specific_subject_id' => $this->specific->id,
            ]);

        $response->assertForbidden();
    }

    public function test_specific_subject_must_match_broad_subject(): void
    {
        $otherBroad = BroadSubject::create(['name' => 'Arts', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('peer-records.store', 'academic'), [
                'peer_type' => 'academic',
                'year' => 2026,
                'faculty_id' => $this->facultyA->id,
                'source_faculty_id' => $this->facultyA->id,
                'title' => 'Dr.',
                'first_name' => 'Jane',
                'last_name' => 'Subject',
                'job_title' => 'Dr',
                'institution' => 'MIT',
                'country' => 'Indonesia',
                'department' => 'Computer Science',
                'territory' => 'Jakarta',
                'email' => 'jane.subject@mit.edu',
                'broad_subject_id' => $otherBroad->id,
                'specific_subject_id' => $this->specific->id,
            ]);

        $response->assertSessionHasErrors('specific_subject_id');
    }

    public function test_peer_email_check_detects_existing_email(): void
    {
        $this->createPeerRecord($this->facultyA, 'draft', [
            'email' => 'alice@mit.edu',
        ]);

        $response = $this->getJson(route('public.peer-email-check', [
            'peer_type' => 'academic',
            'email' => 'Alice@MIT.edu',
        ]));

        $response->assertOk();
        $response->assertJsonPath('exists', true);
    }

    public function test_duplicate_peer_email_fails_validation(): void
    {
        $this->createPeerRecord($this->facultyA, 'draft', [
            'email' => 'alice@mit.edu',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->post(route('peer-records.store', 'academic'), [
                'peer_type' => 'academic',
                'year' => 2026,
                'faculty_id' => $this->facultyA->id,
                'title' => 'Dr.',
                'first_name' => 'Different',
                'last_name' => 'Person',
                'job_title' => 'Professor',
                'institution' => 'MIT',
                'country' => 'Indonesia',
                'department' => 'Computer Science',
                'territory' => 'Jakarta',
                'broad_subject_id' => $this->broad->id,
                'specific_subject_id' => $this->specific->id,
                'email' => 'alice@mit.edu',
            ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_filter_peer_records_with_multiple_values(): void
    {
        $countryUs = Country::create(['name' => 'United States', 'code' => 'US', 'is_active' => true]);
        $countryId = Country::create(['name' => 'Indonesia', 'code' => 'ID', 'is_active' => true]);
        Territory::create(['name' => 'Boston', 'country_id' => $countryUs->id, 'is_active' => true]);
        Territory::create(['name' => 'Semarang', 'country_id' => $countryId->id, 'is_active' => true]);

        $otherBroad = BroadSubject::create(['name' => 'Arts', 'sort_order' => 2, 'is_active' => true]);
        $otherSpecific = SpecificSubject::create([
            'broad_subject_id' => $otherBroad->id,
            'name' => 'Design',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->createPeerRecord($this->facultyA, 'draft', [
            'first_name' => 'Alice',
            'country' => 'United States',
            'territory' => 'Boston',
        ]);
        $this->createPeerRecord($this->facultyB, 'validated', [
            'first_name' => 'Bob',
            'broad_subject_id' => $otherBroad->id,
            'specific_subject_id' => $otherSpecific->id,
            'country' => 'Indonesia',
            'territory' => 'Semarang',
        ]);
        $this->createPeerRecord($this->facultyB, 'locked', [
            'first_name' => 'Carol',
            'country' => 'China',
            'territory' => 'Beijing',
        ]);

        $response = $this->actingAs($this->adminUser)
            ->get(route('peer-records.index', [
                'peerType' => 'academic',
                'faculty_ids' => [$this->facultyA->id, $this->facultyB->id],
                'broad_subject_ids' => [$this->broad->id, $otherBroad->id],
                'specific_subject_ids' => [$this->specific->id, $otherSpecific->id],
                'statuses' => ['draft', 'validated'],
                'countries' => ['United States', 'Indonesia'],
                'territories' => ['Boston', 'Semarang'],
            ]));

        $response->assertOk();

        $dataResponse = $this->actingAs($this->adminUser)
            ->getJson(route('peer-records.datatable', [
                'peerType' => 'academic',
                'faculty_ids' => [$this->facultyA->id, $this->facultyB->id],
                'broad_subject_ids' => [$this->broad->id, $otherBroad->id],
                'specific_subject_ids' => [$this->specific->id, $otherSpecific->id],
                'statuses' => ['draft', 'validated'],
                'countries' => ['United States', 'Indonesia'],
                'territories' => ['Boston', 'Semarang'],
                'draw' => 1,
                'start' => 0,
                'length' => 25,
            ]));

        $dataResponse->assertOk();
        $dataResponse->assertJsonPath('recordsFiltered', 2);
        $this->assertStringContainsString('Alice', $dataResponse->getContent());
        $this->assertStringContainsString('Bob', $dataResponse->getContent());
        $this->assertStringNotContainsString('Carol', $dataResponse->getContent());
    }

    public function test_inactive_user_cannot_login(): void
    {
        $inactive = User::create([
            'name' => 'Inactive', 'email' => 'inactive@test.com',
            'password' => Hash::make('password'), 'role' => 'faculty',
            'faculty_id' => $this->facultyA->id, 'is_active' => false,
        ]);

        $response = $this->actingAs($inactive)->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }
}
