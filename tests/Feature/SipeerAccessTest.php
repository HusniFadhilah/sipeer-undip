<?php

namespace Tests\Feature;

use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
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

    private function createPeerRecord(Faculty $faculty, string $status = 'draft'): PeerRecord
    {
        return PeerRecord::create([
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
        ]);
    }

    public function test_faculty_cannot_see_other_faculty_data(): void
    {
        $recordA = $this->createPeerRecord($this->facultyA);
        $this->createPeerRecord($this->facultyB);

        $response = $this->actingAs($this->facultyUserA)
            ->get(route('peer-records.index', 'academic'));

        $response->assertOk();
        $response->assertSee($recordA->first_name);
        $response->assertDontSee('userb@test.com');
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
                'first_name' => 'Jane',
                'job_title' => 'Dr',
                'institution' => 'MIT',
                'broad_subject_id' => $otherBroad->id,
                'specific_subject_id' => $this->specific->id,
            ]);

        $response->assertSessionHasErrors('specific_subject_id');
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
