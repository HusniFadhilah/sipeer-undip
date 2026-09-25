<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\BroadSubject;
use App\Models\CollectionTarget;
use App\Models\Country;
use App\Models\Faculty;
use App\Models\ImportColumnSetting;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\SurveyLink;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SipeerComprehensiveTest extends TestCase
{
    use RefreshDatabase;

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function makeUser(string $role, ?int $facultyId = null): User
    {
        return User::create([
            'name'       => 'Test ' . $role,
            'email'      => $role . '_' . uniqid() . '@test.com',
            'password'   => Hash::make('password'),
            'role'       => $role,
            'faculty_id' => $facultyId,
            'is_active'  => true,
        ]);
    }

    private function makeSuperAdmin(): User   { return $this->makeUser('super_admin'); }
    private function makeAdmin(): User        { return $this->makeUser('admin'); }
    private function makeFaculty(int $fid): User { return $this->makeUser('faculty', $fid); }

    private function makeBaseData(): array
    {
        $faculty = Faculty::create(['code' => 'FTA', 'name' => 'Fakultas A', 'is_active' => true]);
        $broad   = BroadSubject::create(['name' => 'Engineering', 'sort_order' => 1, 'is_active' => true]);
        $specific = SpecificSubject::create([
            'broad_subject_id' => $broad->id, 'name' => 'CS', 'sort_order' => 1, 'is_active' => true,
        ]);
        return [$faculty, $broad, $specific];
    }

    private function makePeerRecord(Faculty $faculty, BroadSubject $broad, SpecificSubject $specific, string $peerType = 'academic', string $status = 'draft'): PeerRecord
    {
        return PeerRecord::create([
            'faculty_id'         => $faculty->id,
            'source_faculty_id'  => $faculty->id,
            'year'               => 2026,
            'peer_type'          => $peerType,
            'first_name'         => 'John',
            'last_name'          => 'Doe',
            'full_name'          => 'John Doe',
            'job_title'          => 'Professor',
            'institution'        => 'MIT',
            'broad_subject_id'   => $peerType === 'academic' ? $broad->id : null,
            'specific_subject_id'=> $peerType === 'academic' ? $specific->id : null,
            'position'           => $peerType === 'employer' ? 'CEO' : null,
            'company'            => $peerType === 'employer' ? 'Acme Corp' : null,
            'status'             => $status,
        ]);
    }

    // ─── A. Authentication & Role ─────────────────────────────────────────────

    public function test_login_screen_renders(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_unauthenticated_redirect_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_valid_login_redirects_to_dashboard(): void
    {
        $user = $this->makeAdmin();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_invalid_password_fails_login(): void
    {
        $user = $this->makeAdmin();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
    }

    public function test_inactive_user_blocked_after_login(): void
    {
        [$faculty] = $this->makeBaseData();
        $inactive = $this->makeUser('faculty', $faculty->id);
        $inactive->update(['is_active' => false]);

        $this->actingAs($inactive)->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_faculty_user_cannot_access_admin_dashboard(): void
    {
        [$faculty] = $this->makeBaseData();
        $facultyUser = $this->makeFaculty($faculty->id);

        $this->actingAs($facultyUser)->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_super_admin_routes(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('collection-targets.index'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_data_reset(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('data-reset.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_access_all_admin_areas(): void
    {
        $sa = $this->makeSuperAdmin();

        $this->actingAs($sa)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($sa)->get(route('collection-targets.index'))->assertOk();
        $this->actingAs($sa)->get(route('data-reset.index'))->assertOk();
        $this->actingAs($sa)->get(route('survey-links.index'))->assertOk();
    }

    public function test_logout_works(): void
    {
        $user = $this->makeAdmin();

        $this->actingAs($user)->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();
    }

    // ─── B. Dashboard Admin ───────────────────────────────────────────────────

    public function test_admin_dashboard_loads(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_dashboard_with_no_data_no_errors(): void
    {
        $admin = $this->makeAdmin();
        Faculty::create(['code' => 'FAC', 'name' => 'Test Faculty', 'is_active' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_dashboard_reflects_peer_record_counts(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin = $this->makeAdmin();

        $this->makePeerRecord($faculty, $broad, $specific, 'academic');
        $this->makePeerRecord($faculty, $broad, $specific, 'employer');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertOk();

        $stats = $response->viewData('stats');
        $this->assertEquals(1, $stats['academic_total']);
        $this->assertEquals(1, $stats['employer_total']);
        $this->assertEquals(2, $stats['total']);
    }

    public function test_admin_dashboard_filter_by_year(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin = $this->makeAdmin();

        $r2025 = $this->makePeerRecord($faculty, $broad, $specific, 'academic');
        $r2025->update(['year' => 2025]);
        $this->makePeerRecord($faculty, $broad, $specific, 'academic');

        $response = $this->actingAs($admin)->get(route('admin.dashboard', ['year' => 2025]));
        $response->assertOk();

        $stats = $response->viewData('stats');
        $this->assertEquals(1, $stats['academic_total']);
    }

    // ─── C. Collection Targets ────────────────────────────────────────────────

    public function test_super_admin_can_view_collection_targets(): void
    {
        $sa = $this->makeSuperAdmin();

        $this->actingAs($sa)->get(route('collection-targets.index'))->assertOk();
    }

    public function test_super_admin_can_create_collection_target(): void
    {
        $sa = $this->makeSuperAdmin();

        $this->actingAs($sa)->post(route('collection-targets.store'), [
            'peer_type'    => 'academic',
            'year'         => 2026,
            'target_total' => 100,
            'is_active'    => '1',
        ])->assertRedirect(route('collection-targets.index', ['type' => 'academic']));

        $this->assertDatabaseHas('collection_targets', ['year' => 2026, 'peer_type' => 'academic', 'target_total' => 100]);
    }

    public function test_duplicate_year_fails_validation(): void
    {
        $sa = $this->makeSuperAdmin();
        CollectionTarget::create(['year' => 2026, 'peer_type' => 'academic', 'target_total' => 50, 'is_active' => true]);

        $response = $this->actingAs($sa)->post(route('collection-targets.store'), [
            'peer_type'    => 'academic',
            'year'         => 2026,
            'target_total' => 100,
        ]);

        $response->assertSessionHasErrors('year');
    }

    public function test_super_admin_can_update_collection_target(): void
    {
        $sa     = $this->makeSuperAdmin();
        $target = CollectionTarget::create(['year' => 2026, 'peer_type' => 'academic', 'target_total' => 50, 'is_active' => true]);

        $this->actingAs($sa)->put(route('collection-targets.update', $target), [
            'year'         => 2026,
            'target_total' => 200,
            'is_active'    => '1',
        ])->assertRedirect(route('collection-targets.index', ['type' => 'academic']));

        $this->assertDatabaseHas('collection_targets', ['id' => $target->id, 'target_total' => 200]);
    }

    public function test_super_admin_can_delete_collection_target(): void
    {
        $sa     = $this->makeSuperAdmin();
        $target = CollectionTarget::create(['year' => 2027, 'target_total' => 50, 'is_active' => false]);

        $this->actingAs($sa)->delete(route('collection-targets.destroy', $target))
            ->assertRedirect(route('collection-targets.index'));

        $this->assertDatabaseMissing('collection_targets', ['id' => $target->id]);
    }

    public function test_collection_target_year_must_be_integer(): void
    {
        $sa = $this->makeSuperAdmin();

        $response = $this->actingAs($sa)->post(route('collection-targets.store'), [
            'year'         => 'abc',
            'target_total' => 100,
        ]);

        $response->assertSessionHasErrors('year');
    }

    // ─── D. Faculty CRUD ─────────────────────────────────────────────────────

    public function test_admin_can_list_faculties(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('faculties.index'))->assertOk();
    }

    public function test_admin_can_create_faculty(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('faculties.store'), [
            'code'      => 'FTB',
            'name'      => 'Fakultas B',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('faculties', ['code' => 'FTB', 'name' => 'Fakultas B']);
    }

    public function test_admin_can_update_faculty(): void
    {
        $admin   = $this->makeAdmin();
        $faculty = Faculty::create(['code' => 'FTC', 'name' => 'Old Name', 'is_active' => true]);

        $this->actingAs($admin)->put(route('faculties.update', $faculty), [
            'code'      => 'FTC',
            'name'      => 'New Name',
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('faculties', ['id' => $faculty->id, 'name' => 'New Name']);
    }

    public function test_admin_can_delete_faculty_with_no_data(): void
    {
        $admin   = $this->makeAdmin();
        $faculty = Faculty::create(['code' => 'FTD', 'name' => 'Empty Faculty', 'is_active' => true]);

        $this->actingAs($admin)->delete(route('faculties.destroy', $faculty))
            ->assertRedirect();

        $this->assertDatabaseMissing('faculties', ['id' => $faculty->id]);
    }

    // ─── E. User Management ──────────────────────────────────────────────────

    public function test_admin_can_list_users(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('users.index'))->assertOk();
    }

    public function test_admin_can_create_user(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('users.store'), [
            'name'     => 'New User',
            'email'    => 'newuser@test.com',
            'password' => 'password',
            'role'     => 'admin',
            'is_active'=> '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'newuser@test.com', 'role' => 'admin']);
    }

    public function test_new_user_password_is_hashed(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('users.store'), [
            'name'     => 'Hash Test',
            'email'    => 'hashtest@test.com',
            'password' => 'password',
            'role'     => 'admin',
            'is_active'=> '1',
        ]);

        $user = User::where('email', 'hashtest@test.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertNotEquals('password', $user->password);
    }

    public function test_duplicate_email_fails_validation(): void
    {
        $admin    = $this->makeAdmin();
        $existing = $this->makeUser('admin');

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name'     => 'Dup User',
            'email'    => $existing->email,
            'password' => 'password',
            'role'     => 'admin',
            'is_active'=> '1',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_edit_user_blank_password_keeps_old_password(): void
    {
        $admin = $this->makeAdmin();
        $user  = $this->makeUser('admin');
        $oldHash = $user->password;

        $this->actingAs($admin)->put(route('users.update', $user), [
            'name'     => $user->name,
            'email'    => $user->email,
            'password' => '',
            'role'     => 'admin',
            'is_active'=> '1',
        ])->assertRedirect();

        $this->assertEquals($oldHash, $user->fresh()->password);
    }

    // ─── F/I/J. Peer Records ─────────────────────────────────────────────────

    public function test_faculty_can_create_academic_peer_record(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);

        $response = $this->actingAs($user)->post(route('peer-records.store', 'academic'), [
            'peer_type'          => 'academic',
            'year'               => 2026,
            'source_faculty_id'  => $faculty->id,
            'title'              => 'Dr.',
            'first_name'         => 'Jane',
            'last_name'          => 'Smith',
            'job_title'          => 'Professor',
            'institution'        => 'UI',
            'country'            => 'Indonesia',
            'department'         => 'Computer Science',
            'territory'          => 'Jakarta',
            'email'              => 'jane.smith@ui.ac.id',
            'broad_subject_id'   => $broad->id,
            'specific_subject_id'=> $specific->id,
        ]);

        $response->assertRedirect(route('peer-records.index', 'academic'));
        $this->assertDatabaseHas('peer_records', ['first_name' => 'Jane', 'peer_type' => 'academic', 'faculty_id' => $faculty->id]);
    }

    public function test_faculty_can_create_employer_peer_record(): void
    {
        [$faculty] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);

        $broad = BroadSubject::create(['name' => 'Manufacturing', 'type' => 'employer', 'sort_order' => 1, 'is_active' => true]);
        $specific = SpecificSubject::create([
            'broad_subject_id' => $broad->id, 'name' => 'Automotive', 'sort_order' => 1, 'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('peer-records.store', 'employer'), [
            'peer_type'  => 'employer',
            'year'       => 2026,
            'title'      => 'Mr.',
            'first_name' => 'Bob',
            'last_name'  => 'Builder',
            'position'   => 'CEO',
            'industry'   => 'Technology',
            'company'    => 'Acme Corp',
            'country'    => 'Indonesia',
            'email'      => 'bob.builder@acmecorp.com',
            'broad_subject_id'    => $broad->id,
            'specific_subject_id' => $specific->id,
        ]);

        $response->assertRedirect(route('peer-records.index', 'employer'));
        $this->assertDatabaseHas('peer_records', ['first_name' => 'Bob', 'peer_type' => 'employer']);
    }

    public function test_faculty_cannot_edit_other_faculty_record(): void
    {
        [$facultyA, $broad, $specific] = $this->makeBaseData();
        $facultyB = Faculty::create(['code' => 'FTB', 'name' => 'Fakultas B', 'is_active' => true]);
        $userB    = $this->makeFaculty($facultyB->id);

        $record = $this->makePeerRecord($facultyA, $broad, $specific);

        $response = $this->actingAs($userB)->put(route('peer-records.update', ['academic', $record]), [
            'peer_type'          => 'academic',
            'year'               => 2026,
            'source_faculty_id'  => $facultyA->id,
            'first_name'         => 'Hacker',
            'job_title'          => 'Prof',
            'institution'        => 'MIT',
            'broad_subject_id'   => $broad->id,
            'specific_subject_id'=> $specific->id,
        ]);

        $response->assertForbidden();
    }

    public function test_faculty_cannot_delete_other_faculty_record(): void
    {
        [$facultyA, $broad, $specific] = $this->makeBaseData();
        $facultyB = Faculty::create(['code' => 'FTB', 'name' => 'Fakultas B', 'is_active' => true]);
        $userB    = $this->makeFaculty($facultyB->id);

        $record = $this->makePeerRecord($facultyA, $broad, $specific);

        $this->actingAs($userB)->delete(route('peer-records.destroy', ['academic', $record]))
            ->assertForbidden();
    }

    public function test_faculty_cannot_edit_locked_record(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $user   = $this->makeFaculty($faculty->id);
        $record = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'locked');

        $response = $this->actingAs($user)->put(route('peer-records.update', ['academic', $record]), [
            'peer_type'          => 'academic',
            'year'               => 2026,
            'source_faculty_id'  => $faculty->id,
            'first_name'         => 'Hacker',
            'job_title'          => 'Prof',
            'institution'        => 'MIT',
            'broad_subject_id'   => $broad->id,
            'specific_subject_id'=> $specific->id,
        ]);

        $response->assertForbidden();
    }

    public function test_faculty_editing_record_that_needs_revision_resubmits_it(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);
        $record = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'need_revision');

        $response = $this->actingAs($user)->put(route('peer-records.update', ['academic', $record]), [
            'peer_type'           => 'academic',
            'year'                => 2026,
            'title'               => 'Dr.',
            'first_name'          => 'John',
            'last_name'           => 'Doe',
            'job_title'           => 'Professor',
            'department'          => 'Computer Science',
            'institution'         => 'MIT',
            'email'               => 'john.doe@mit.edu',
            'country'             => 'United States',
            'territory'           => 'Massachusetts',
            'phone'               => '+16172531000',
            'notes'               => 'Revised as requested.',
            'faculty_contact_person' => 'Faculty Admin',
            'broad_subject_id'    => $broad->id,
            'specific_subject_id' => $specific->id,
        ]);

        $response->assertRedirect(route('peer-records.index', 'academic'));
        $this->assertSame('submitted', $record->fresh()->status);
    }

    public function test_super_admin_can_enable_multiple_subject_selection_for_internal_form(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $secondBroad = BroadSubject::create(['name' => 'Science', 'sort_order' => 2, 'is_active' => true]);
        $secondSpecific = SpecificSubject::create([
            'broad_subject_id' => $secondBroad->id,
            'name' => 'Biology',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        $admin = $this->makeSuperAdmin();

        ImportColumnSetting::seedDefaults();
        ImportColumnSetting::where('context', 'academic_internal')
            ->whereIn('column_key', ['broad_subject', 'specific_subject'])
            ->update(['allows_multiple' => true]);

        $response = $this->actingAs($admin)->post(route('peer-records.store', 'academic'), [
            'peer_type' => 'academic',
            'year' => 2026,
            'faculty_id' => $faculty->id,
            'title' => 'Dr.',
            'first_name' => 'Multi',
            'last_name' => 'Subject',
            'job_title' => 'Professor',
            'department' => 'Research',
            'institution' => 'MIT',
            'country' => 'United States',
            'territory' => 'Massachusetts',
            'email' => 'multi.subject@mit.edu',
            'broad_subject_ids' => [$broad->id, $secondBroad->id],
            'specific_subject_ids' => [$specific->id, $secondSpecific->id],
        ]);

        $response->assertRedirect(route('peer-records.index', 'academic'));
        $record = PeerRecord::where('email', 'multi.subject@mit.edu')->firstOrFail();

        $this->assertSame($broad->id, $record->broad_subject_id);
        $this->assertSame($specific->id, $record->specific_subject_id);
        $this->assertSame([$broad->id, $secondBroad->id], $record->broad_subject_ids);
        $this->assertSame([$specific->id, $secondSpecific->id], $record->specific_subject_ids);
    }

    public function test_admin_can_see_all_peer_records_for_all_faculties(): void
    {
        [$facultyA, $broad, $specific] = $this->makeBaseData();
        $facultyB = Faculty::create(['code' => 'FTB', 'name' => 'Fakultas B', 'is_active' => true]);
        $admin    = $this->makeAdmin();

        $this->makePeerRecord($facultyA, $broad, $specific);
        $this->makePeerRecord($facultyB, $broad, $specific);

        $this->assertEquals(2, PeerRecord::count());

        $this->actingAs($admin)->get(route('peer-records.index', 'academic'))->assertOk();
    }

    public function test_specific_subject_must_match_broad_subject(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $otherBroad = BroadSubject::create(['name' => 'Arts', 'sort_order' => 2, 'is_active' => true]);
        $admin      = $this->makeAdmin();

        $response = $this->actingAs($admin)->post(route('peer-records.store', 'academic'), [
            'peer_type'          => 'academic',
            'year'               => 2026,
            'faculty_id'         => $faculty->id,
            'source_faculty_id'  => $faculty->id,
            'title'              => 'Dr.',
            'first_name'         => 'Test',
            'last_name'          => 'Subject',
            'job_title'          => 'Prof',
            'institution'        => 'MIT',
            'country'            => 'Indonesia',
            'department'         => 'Computer Science',
            'territory'          => 'Jakarta',
            'email'              => 'test.subject@mit.edu',
            'broad_subject_id'   => $otherBroad->id,
            'specific_subject_id'=> $specific->id,
        ]);

        $response->assertSessionHasErrors('specific_subject_id');
    }

    public function test_admin_can_delete_peer_record(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin  = $this->makeAdmin();
        $record = $this->makePeerRecord($faculty, $broad, $specific);

        $this->actingAs($admin)->delete(route('peer-records.destroy', ['academic', $record]))
            ->assertRedirect(route('peer-records.index', 'academic'));

        $this->assertDatabaseMissing('peer_records', ['id' => $record->id]);
    }

    public function test_admin_can_update_peer_record_status(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin  = $this->makeAdmin();
        $record = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'submitted');

        $this->actingAs($admin)->post(route('peer-records.status', ['academic', $record]), [
            'status' => 'validated',
        ])->assertRedirect();

        $this->assertEquals('validated', $record->fresh()->status);
    }

    public function test_faculty_can_submit_draft_record(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $user   = $this->makeFaculty($faculty->id);
        $record = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'draft');

        $this->actingAs($user)->post(route('peer-records.status', ['academic', $record]), [
            'status' => 'submitted',
        ])->assertRedirect();

        $this->assertEquals('submitted', $record->fresh()->status);
    }

    // ─── G. Survey Links ─────────────────────────────────────────────────────

    public function test_super_admin_can_create_survey_link(): void
    {
        $sa = $this->makeSuperAdmin();

        $this->actingAs($sa)->post(route('survey-links.store'), [
            'peer_type'    => 'academic',
            'label'        => 'Test Link',
            'survey_title' => 'Academic Peer Survey',
            'form_type'    => 'nominate',
        ])->assertRedirect();

        $this->assertDatabaseHas('survey_links', ['peer_type' => 'academic', 'label' => 'Test Link']);
    }

    public function test_survey_link_token_is_unique_32_chars(): void
    {
        $sa = $this->makeSuperAdmin();

        $this->actingAs($sa)->post(route('survey-links.store'), [
            'peer_type' => 'academic',
        ]);

        $link = SurveyLink::latest()->first();
        $this->assertNotNull($link);
        $this->assertEquals(32, strlen($link->token));
    }

    public function test_admin_can_toggle_survey_link(): void
    {
        $sa   = $this->makeSuperAdmin();
        $link = SurveyLink::create([
            'peer_type' => 'academic', 'token' => 'testtoken123456789012345678901234',
            'is_active' => true, 'form_type' => 'nominate',
        ]);

        $this->actingAs($sa)->patch(route('survey-links.toggle', $link))
            ->assertRedirect();

        $this->assertFalse($link->fresh()->is_active);
    }

    public function test_inactive_survey_link_returns_404(): void
    {
        SurveyLink::create([
            'peer_type' => 'academic', 'token' => 'inactivetoken12345678901234567',
            'is_active' => false, 'form_type' => 'nominate',
        ]);

        $this->get(route('public.survey.show', 'inactivetoken12345678901234567'))
            ->assertNotFound();
    }

    public function test_active_survey_link_shows_form(): void
    {
        SurveyLink::create([
            'peer_type' => 'academic', 'token' => 'activetoken1234567890123456789',
            'is_active' => true, 'form_type' => 'nominate',
        ]);

        $this->get(route('public.survey.show', 'activetoken1234567890123456789'))
            ->assertOk();
    }

    // ─── M. Public Survey Submit ──────────────────────────────────────────────

    public function test_submit_academic_survey_creates_peer_record(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $token = 'surveyacademictoken123456789012';
        SurveyLink::create([
            'peer_type' => 'academic', 'token' => $token,
            'is_active' => true, 'form_type' => 'nominate',
        ]);

        $this->post(route('public.survey.store', $token), [
            'consent'             => '1',
            'faculty_id'          => $faculty->id,
            'title'               => 'Dr.',
            'first_name'          => 'Peer',
            'last_name'           => 'Nominee',
            'job_title'           => 'Professor',
            'institution'         => 'Harvard',
            'country'             => 'United States',
            'department'          => 'Computer Science',
            'territory'           => 'Massachusetts',
            'email'               => 'peer.nominee@harvard.edu',
            'broad_subject_id'    => $broad->id,
            'specific_subject_id' => $specific->id,
            'submitter_first_name'=> 'Sub',
            'submitter_last_name' => 'Mitter',
            'submitter_email'     => 'sub@university.edu',
        ])->assertRedirect(route('public.survey.success'));

        $this->assertDatabaseHas('peer_records', [
            'first_name'  => 'Peer',
            'peer_type'   => 'academic',
            'status'      => 'submitted',
            'faculty_id'  => $faculty->id,
        ]);
    }

    public function test_submit_employer_survey_creates_peer_record(): void
    {
        [$faculty] = $this->makeBaseData();
        $token = 'surveyemployertoken12345678901';
        SurveyLink::create([
            'peer_type' => 'employer', 'token' => $token,
            'is_active' => true, 'form_type' => 'nominate',
        ]);

        $this->post(route('public.survey.store', $token), [
            'consent'             => '1',
            'faculty_id'          => $faculty->id,
            'title'               => 'Mr.',
            'first_name'          => 'Emp',
            'last_name'           => 'Loyee',
            'position'            => 'Director',
            'industry'            => 'Finance',
            'company'             => 'Big Bank',
            'country'             => 'Indonesia',
            'email'               => 'emp.loyee@bigbank.com',
            'submitter_first_name'=> 'Sub',
            'submitter_last_name' => 'Mitter',
            'submitter_email'     => 'sub@company.com',
        ])->assertRedirect(route('public.survey.success'));

        $this->assertDatabaseHas('peer_records', [
            'first_name' => 'Emp',
            'peer_type'  => 'employer',
            'status'     => 'submitted',
        ]);
    }

    public function test_survey_requires_consent(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $token = 'consenttesttoken1234567890123456';
        SurveyLink::create([
            'peer_type' => 'academic', 'token' => $token,
            'is_active' => true, 'form_type' => 'nominate',
        ]);

        $response = $this->post(route('public.survey.store', $token), [
            'faculty_id'          => $faculty->id,
            'first_name'          => 'Peer',
            'job_title'           => 'Professor',
            'institution'         => 'Harvard',
            'broad_subject_id'    => $broad->id,
            'specific_subject_id' => $specific->id,
        ]);

        $response->assertSessionHasErrors('consent');
    }

    // ─── P. Data Reset ────────────────────────────────────────────────────────

    public function test_super_admin_can_view_data_reset(): void
    {
        $sa = $this->makeSuperAdmin();

        $this->actingAs($sa)->get(route('data-reset.index'))->assertOk();
    }

    public function test_data_reset_requires_confirmation_keyword(): void
    {
        $sa = $this->makeSuperAdmin();

        $response = $this->actingAs($sa)->delete(route('data-reset.destroy'), [
            'peer_types'   => ['academic'],
            'confirmation' => 'WRONG',
        ]);

        $response->assertSessionHasErrors('confirmation');
    }

    public function test_data_reset_deletes_academic_only(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $sa = $this->makeSuperAdmin();

        $academic = $this->makePeerRecord($faculty, $broad, $specific, 'academic');
        $employer = $this->makePeerRecord($faculty, $broad, $specific, 'employer');

        $this->actingAs($sa)->delete(route('data-reset.destroy'), [
            'peer_types'   => ['academic'],
            'confirmation' => 'RESET',
        ])->assertRedirect(route('data-reset.index'));

        $this->assertDatabaseMissing('peer_records', ['id' => $academic->id]);
        $this->assertDatabaseHas('peer_records', ['id' => $employer->id]);
    }

    public function test_data_reset_both_types_deletes_all_records(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $sa = $this->makeSuperAdmin();

        $this->makePeerRecord($faculty, $broad, $specific, 'academic');
        $this->makePeerRecord($faculty, $broad, $specific, 'employer');

        $this->actingAs($sa)->delete(route('data-reset.destroy'), [
            'peer_types'   => ['academic', 'employer'],
            'confirmation' => 'RESET',
        ])->assertRedirect(route('data-reset.index'));

        $this->assertEquals(0, PeerRecord::count());
    }

    public function test_data_reset_does_not_delete_master_data(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $sa = $this->makeSuperAdmin();

        $this->makePeerRecord($faculty, $broad, $specific, 'academic');

        $this->actingAs($sa)->delete(route('data-reset.destroy'), [
            'peer_types'   => ['academic', 'employer'],
            'confirmation' => 'RESET',
        ]);

        $this->assertDatabaseHas('faculties', ['id' => $faculty->id]);
        $this->assertDatabaseHas('broad_subjects', ['id' => $broad->id]);
        $this->assertDatabaseHas('specific_subjects', ['id' => $specific->id]);
    }

    // ─── Q. Audit Log ────────────────────────────────────────────────────────

    public function test_admin_can_view_audit_log(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('audit-logs.index'))->assertOk();
    }

    public function test_audit_log_entry_created_on_data_reset(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $sa = $this->makeSuperAdmin();

        $this->makePeerRecord($faculty, $broad, $specific, 'academic');
        $countBefore = AuditLog::count();

        $this->actingAs($sa)->delete(route('data-reset.destroy'), [
            'peer_types'   => ['academic'],
            'confirmation' => 'RESET',
        ]);

        $this->assertGreaterThan($countBefore, AuditLog::count());
        $this->assertDatabaseHas('audit_logs', ['action' => 'data_reset']);
    }

    public function test_audit_log_entry_created_on_peer_create(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('peer-records.store', 'academic'), [
            'peer_type'          => 'academic',
            'year'               => 2026,
            'faculty_id'         => $faculty->id,
            'source_faculty_id'  => $faculty->id,
            'title'              => 'Dr.',
            'first_name'         => 'AuditTest',
            'last_name'          => 'Record',
            'job_title'          => 'Prof',
            'institution'        => 'MIT',
            'country'            => 'Indonesia',
            'department'         => 'Computer Science',
            'territory'          => 'Jakarta',
            'email'              => 'audittest.record@mit.edu',
            'broad_subject_id'   => $broad->id,
            'specific_subject_id'=> $specific->id,
        ]);

        $this->assertDatabaseHas('audit_logs', ['action' => 'create_peer']);
    }

    // ─── R. Email Campaign ───────────────────────────────────────────────────

    public function test_admin_can_view_email_campaigns(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('emails.index'))->assertOk();
    }

    public function test_faculty_cannot_view_email_campaigns(): void
    {
        [$faculty] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);

        $this->actingAs($user)->get(route('emails.index'))->assertForbidden();
    }

    // ─── S. Translation / Route ──────────────────────────────────────────────

    public function test_public_api_specific_subjects_returns_json(): void
    {
        $broad = BroadSubject::create(['name' => 'Tech', 'sort_order' => 1, 'is_active' => true]);
        SpecificSubject::create([
            'broad_subject_id' => $broad->id, 'name' => 'AI', 'sort_order' => 1, 'is_active' => true,
        ]);
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->getJson('/api/specific-subjects?broad_subject_id=' . $broad->id);
        $response->assertOk()->assertJsonFragment(['name' => 'AI']);
    }

    public function test_public_api_countries_returns_json(): void
    {
        Country::create(['name' => 'Indonesia', 'code' => 'ID', 'is_active' => true]);
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->getJson('/api/countries?q=Indo');
        $response->assertOk()->assertJsonFragment(['name' => 'Indonesia']);
    }

    // ─── U. Security ─────────────────────────────────────────────────────────

    public function test_faculty_cannot_access_other_faculty_peer_record_show(): void
    {
        [$facultyA, $broad, $specific] = $this->makeBaseData();
        $facultyB = Faculty::create(['code' => 'FTB', 'name' => 'Fakultas B', 'is_active' => true]);
        $userB    = $this->makeFaculty($facultyB->id);

        $record = $this->makePeerRecord($facultyA, $broad, $specific);

        $this->actingAs($userB)->get(route('peer-records.show', ['academic', $record]))
            ->assertForbidden();
    }

    public function test_peer_type_invalid_returns_404(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('peer-records.index', 'invalid'))
            ->assertNotFound();
    }

    // ─── T. Database Integrity ───────────────────────────────────────────────

    public function test_peer_record_full_name_auto_computed(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('peer-records.store', 'academic'), [
            'peer_type'          => 'academic',
            'year'               => 2026,
            'faculty_id'         => $faculty->id,
            'source_faculty_id'  => $faculty->id,
            'title'              => 'Dr.',
            'first_name'         => 'John',
            'last_name'          => 'Doe',
            'job_title'          => 'Prof',
            'institution'        => 'MIT',
            'country'            => 'Indonesia',
            'department'         => 'Computer Science',
            'territory'          => 'Jakarta',
            'email'              => 'john.doe@mit.edu',
            'broad_subject_id'   => $broad->id,
            'specific_subject_id'=> $specific->id,
        ]);

        $record = PeerRecord::where('first_name', 'John')->first();
        $this->assertNotNull($record);
        $this->assertStringContainsString('John', $record->full_name);
        $this->assertStringContainsString('Doe', $record->full_name);
    }

    public function test_peer_record_employer_required_fields(): void
    {
        [$faculty] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);

        $response = $this->actingAs($user)->post(route('peer-records.store', 'employer'), [
            'peer_type'  => 'employer',
            'year'       => 2026,
            'first_name' => 'Bob',
            // missing position, industry, company
        ]);

        $response->assertSessionHasErrors(['position', 'industry', 'company']);
    }

    public function test_peer_record_academic_required_fields(): void
    {
        [$faculty] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);

        $response = $this->actingAs($user)->post(route('peer-records.store', 'academic'), [
            'peer_type'  => 'academic',
            'year'       => 2026,
            'first_name' => 'Jane',
            // missing job_title, institution, broad_subject_id, specific_subject_id
        ]);

        $response->assertSessionHasErrors(['job_title', 'institution']);
    }

    // ─── Bulk Operations ─────────────────────────────────────────────────────

    public function test_admin_bulk_status_update(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin = $this->makeAdmin();

        $r1 = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'submitted');
        $r2 = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'submitted');

        $this->actingAs($admin)->post(route('peer-records.bulk-status', 'academic'), [
            'ids'    => [$r1->id, $r2->id],
            'status' => 'validated',
        ])->assertRedirect();

        $this->assertEquals('validated', $r1->fresh()->status);
        $this->assertEquals('validated', $r2->fresh()->status);
    }

    public function test_faculty_bulk_status_only_allows_submitted(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $user = $this->makeFaculty($faculty->id);

        $record = $this->makePeerRecord($faculty, $broad, $specific, 'academic', 'draft');

        $response = $this->actingAs($user)->post(route('peer-records.bulk-status', 'academic'), [
            'ids'    => [$record->id],
            'status' => 'validated',
        ]);

        $response->assertSessionHasErrors('status');
    }

    public function test_admin_bulk_delete(): void
    {
        [$faculty, $broad, $specific] = $this->makeBaseData();
        $admin = $this->makeAdmin();

        $r1 = $this->makePeerRecord($faculty, $broad, $specific);
        $r2 = $this->makePeerRecord($faculty, $broad, $specific);

        $this->actingAs($admin)->post(route('peer-records.bulk-delete', 'academic'), [
            'ids' => [$r1->id, $r2->id],
        ])->assertRedirect();

        $this->assertDatabaseMissing('peer_records', ['id' => $r1->id]);
        $this->assertDatabaseMissing('peer_records', ['id' => $r2->id]);
    }
}
