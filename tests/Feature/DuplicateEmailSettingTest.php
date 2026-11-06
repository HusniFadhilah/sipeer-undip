<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\SurveyLink;
use App\Models\User;
use App\Services\PeerDuplicateChecker;
use App\Services\PeerImportPreviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DuplicateEmailSettingTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    private function peerData(): array
    {
        $faculty = Faculty::create(['code' => 'TEST', 'name' => 'Test Faculty', 'is_active' => true]);
        $broad = BroadSubject::create(['name' => 'Engineering', 'type' => 'academic', 'is_active' => true]);
        $specific = SpecificSubject::create(['name' => 'Computer Science', 'broad_subject_id' => $broad->id, 'is_active' => true]);

        return [
            'peer_type' => 'academic', 'year' => 2026,
            'faculty_id' => $faculty->id, 'source_faculty_id' => $faculty->id,
            'title' => 'Dr.', 'first_name' => 'Jane', 'last_name' => 'Smith',
            'job_title' => 'Professor', 'department' => 'Computer Science',
            'institution' => 'Universitas Indonesia', 'country' => 'Indonesia',
            'territory' => 'Jakarta', 'email' => 'jane.smith@ui.ac.id',
            'phone' => '+628123456789', 'faculty_contact_person' => 'Faculty Contact',
            'broad_subject_id' => $broad->id, 'specific_subject_id' => $specific->id,
            'notes' => 'Test record',
        ];
    }

    public function test_admin_can_toggle_checking_and_keep_the_previous_year_gap(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->put(route('duplicate-settings.update'), ['enabled' => '1', 'year_gap' => '5'])
            ->assertSessionHasNoErrors()->assertRedirect(route('duplicate-settings.edit'));
        $this->assertSame('1', AppSetting::get('duplicate_email_enabled'));
        $this->assertSame('5', AppSetting::get('duplicate_email_year_gap'));

        $this->put(route('duplicate-settings.update'), ['enabled' => '0'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertFalse((new PeerDuplicateChecker())->isEnabled());
        $this->assertSame('5', AppSetting::get('duplicate_email_year_gap'));
        $this->get(route('duplicate-settings.edit'))->assertOk()->assertViewHas('enabled', false);

        $this->put(route('duplicate-settings.update'), ['enabled' => '1', 'year_gap' => '2'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertTrue((new PeerDuplicateChecker())->isEnabled());
        $this->assertSame('2', AppSetting::get('duplicate_email_year_gap'));
    }

    public function test_enabled_checking_requires_a_positive_year_gap(): void
    {
        $this->actingAs($this->admin());
        foreach ([null, 0, -1, 'invalid'] as $gap) {
            $this->put(route('duplicate-settings.update'), ['enabled' => '1', 'year_gap' => $gap])
                ->assertSessionHasErrors('year_gap');
        }
        $this->assertNull(AppSetting::get('duplicate_email_enabled'));
    }

    #[DataProvider('peerTypes')]
    public function test_checker_preserves_legacy_policy_and_honors_the_toggle_and_year_gap(string $type): void
    {
        $existing = PeerRecord::create(['peer_type' => $type, 'year' => 2021, 'first_name' => 'Jane', 'last_name' => 'Smith', 'email' => 'jane@ui.ac.id']);
        $checker = new PeerDuplicateChecker();
        $this->assertTrue($checker->isEnabled());
        $this->assertSame($existing->id, $checker->findConflictingEmail($type, ' JANE@UI.AC.ID ', 2026)?->id);
        AppSetting::set('duplicate_email_year_gap', '5');
        $this->assertNotNull($checker->findConflictingEmail($type, 'jane@ui.ac.id', 2025));
        $this->assertNull($checker->findConflictingEmail($type, 'jane@ui.ac.id', 2026));
        $this->assertNotNull($checker->findConflictingIdentity($type, 'Jane', 'Smith', 'jane@ui.ac.id', 2021));
        AppSetting::set('duplicate_email_enabled', '0');
        $this->assertNull($checker->findConflictingEmail($type, 'jane@ui.ac.id', 2021));
        $this->assertNull($checker->findConflictingIdentity($type, 'Jane', 'Smith', 'jane@ui.ac.id', 2021));
        AppSetting::set('duplicate_email_enabled', '1');
        $this->assertNotNull($checker->findConflictingEmail($type, 'jane@ui.ac.id', 2021));
    }

    public static function peerTypes(): array
    {
        return [['academic'], ['employer']];
    }

    public function test_disabled_checking_allows_existing_and_same_form_duplicates(): void
    {
        $data = $this->peerData();
        PeerRecord::create($data);
        AppSetting::set('duplicate_email_enabled', '0');
        $this->actingAs($this->admin())->post(route('peer-records.store', 'academic'), $data)
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->post(route('peer-records.store-multiple', 'academic'), ['rows' => [$data, $data]])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(4, PeerRecord::where('email', $data['email'])->count());
    }

    public function test_disabled_checking_allows_duplicate_updates_in_one_form(): void
    {
        $data = $this->peerData();
        $first = PeerRecord::create($data);
        $second = PeerRecord::create(array_replace($data, ['email' => 'other@ui.ac.id']));
        AppSetting::set('duplicate_email_enabled', '0');
        $this->actingAs($this->admin())->put(route('peer-records.update-multiple', 'academic'), [
            'rows' => [array_merge($data, ['id' => $first->id]), array_merge($data, ['id' => $second->id])],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame($data['email'], $second->fresh()->email);
    }

    public function test_excel_preview_accepts_duplicates_only_when_disabled(): void
    {
        $data = $this->peerData();
        PeerRecord::create($data);
        Storage::fake('local');
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['Year', 'Peer Type', 'Faculty', 'Title', 'First Name', 'Last Name', 'Job Title', 'Department', 'Institution', 'Country', 'Email', 'Broad Subject', 'Specific Subject', 'Phone', 'Notes', 'Faculty Contact Person'], escape: '');
        $row = [2026, 'academic', 'Test Faculty', 'Dr.', 'Jane', 'Smith', 'Professor', 'Computer Science', 'Universitas Indonesia', 'Indonesia', $data['email'], 'Engineering', 'Computer Science', $data['phone'], 'Test record', 'Faculty Contact'];
        fputcsv($stream, $row, escape: '');
        fputcsv($stream, $row, escape: '');
        rewind($stream);
        Storage::disk('local')->put('duplicates.csv', stream_get_contents($stream));
        fclose($stream);
        $admin = $this->admin();
        AppSetting::set('duplicate_email_enabled', '0');
        $preview = (new PeerImportPreviewService())->preview('duplicates.csv', 'academic', $admin, 2026);
        $this->assertSame(2, $preview['valid'], json_encode($preview['rows']));
        AppSetting::set('duplicate_email_enabled', '1');
        $preview = (new PeerImportPreviewService())->preview('duplicates.csv', 'academic', $admin, 2026);
        $this->assertSame(2, $preview['invalid']);
        PeerRecord::query()->delete();
        $preview = (new PeerImportPreviewService())->preview('duplicates.csv', 'academic', $admin, 2026);
        $this->assertSame(1, $preview['valid']);
        $this->assertSame(1, $preview['invalid']);
    }

    public function test_disabled_checking_allows_a_public_survey_duplicate(): void
    {
        $data = $this->peerData();
        PeerRecord::create($data);
        AppSetting::set('duplicate_email_enabled', '0');
        $link = SurveyLink::create(['token' => 'duplicate-test', 'peer_type' => 'academic', 'form_type' => 'self', 'is_active' => true, 'survey_title' => 'Test']);
        $this->post(route('public.survey.store', $link->token), array_merge($data, ['consent' => '1']))
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(2, PeerRecord::where('email', $data['email'])->count());
    }
}
