<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\BroadSubject;
use App\Models\Faculty;
use App\Models\PeerRecord;
use App\Models\SpecificSubject;
use App\Models\SurveyLink;
use App\Models\User;
use App\Rules\BannedEmailKeyword;
use App\Rules\InstitutionalEmail;
use App\Services\PeerImportPreviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PeerEmailPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    }

    private function peerData(string $type): array
    {
        $faculty = Faculty::create(['code' => 'TEST', 'name' => 'Test Faculty', 'is_active' => true]);
        $broad = BroadSubject::create(['name' => 'Engineering', 'type' => $type, 'is_active' => true]);
        $specific = SpecificSubject::create(['name' => 'Computer Science', 'broad_subject_id' => $broad->id, 'is_active' => true]);

        return [
            'peer_type' => $type, 'year' => 2026, 'faculty_id' => $faculty->id, 'source_faculty_id' => $faculty->id,
            'title' => 'Dr.', 'first_name' => 'Jane', 'last_name' => 'Smith',
            'job_title' => 'Professor', 'department' => 'Computer Science', 'institution' => 'Example University',
            'position' => 'Manager', 'industry' => 'Technology', 'company' => 'Example Company',
            'country' => 'Indonesia', 'territory' => 'Jakarta', 'email' => 'jane@gmail.com',
            'phone' => '+628123456789', 'faculty_contact_person' => 'Faculty Contact',
            'broad_subject_id' => $broad->id, 'specific_subject_id' => $specific->id, 'notes' => 'Test record',
        ];
    }

    public function test_settings_preserve_the_legacy_list_until_saved_and_allow_independent_empty_lists(): void
    {
        AppSetting::set('banned_email_keywords', 'legacy');
        $this->assertTrue(InstitutionalEmail::isRequiredFor('academic'));
        $this->assertTrue(InstitutionalEmail::isRequiredFor('employer'));
        $this->assertSame(['legacy'], BannedEmailKeyword::keywords('academic'));
        $this->assertSame(['legacy'], BannedEmailKeyword::keywords('employer'));

        $this->actingAs($this->admin())->get(route('banned-email-settings.edit'))
            ->assertOk()->assertSee('academic[require_institutional]', false)->assertSee('employer[keywords]', false);
        $this->put(route('banned-email-settings.update'), [
            'academic' => ['require_institutional' => '0', 'keywords' => ' UNDIP, Alumni,undip, '],
            'employer' => ['require_institutional' => '1', 'keywords' => ''],
        ])->assertSessionHasNoErrors()->assertRedirect(route('banned-email-settings.edit'));

        $this->assertFalse(InstitutionalEmail::isRequiredFor('academic'));
        $this->assertTrue(InstitutionalEmail::isRequiredFor('employer'));
        $this->assertSame(['undip', 'alumni'], BannedEmailKeyword::keywords('academic'));
        $this->assertSame([], BannedEmailKeyword::keywords('employer'));
        $this->assertSame('legacy', AppSetting::get('banned_email_keywords'));
    }

    public function test_invalid_settings_do_not_partially_update_either_peer_type(): void
    {
        $this->actingAs($this->admin())->put(route('banned-email-settings.update'), [
            'academic' => ['require_institutional' => '0', 'keywords' => 'changed'],
            'employer' => ['require_institutional' => 'invalid', 'keywords' => 'other'],
        ])->assertSessionHasErrors('employer.require_institutional');
        $this->assertNull(AppSetting::get('institutional_email_required_academic'));
        $this->assertNull(AppSetting::get('banned_email_keywords_academic'));
    }

    public function test_browser_validation_receives_the_independent_peer_policies(): void
    {
        AppSetting::set('institutional_email_required_academic', '0');
        AppSetting::set('banned_email_keywords_academic', 'academic-only');
        AppSetting::set('banned_email_keywords_employer', 'employer-only');
        $html = view('peer-records.partials.institutional-email-client-validation', ['peerType' => 'academic'])->render();
        $this->assertStringContainsString('academic: false', $html);
        $this->assertStringContainsString('employer: true', $html);
        $this->assertStringContainsString('academic: ["academic-only"]', $html);
        $this->assertStringContainsString('employer: ["employer-only"]', $html);
    }

    #[DataProvider('peerTypes')]
    public function test_relaxation_preserves_format_validation_and_peer_specific_keywords(string $type): void
    {
        $other = $type === 'academic' ? 'employer' : 'academic';
        AppSetting::set('institutional_email_required_' . $type, '0');
        AppSetting::set('banned_email_keywords_' . $type, 'blocked');
        AppSetting::set('banned_email_keywords_' . $other, 'otherword');
        $rules = fn ($peerType) => ['email' => ['bail', 'email', new InstitutionalEmail($peerType), new BannedEmailKeyword($peerType)]];

        $this->assertTrue(Validator::make(['email' => 'jane@gmail.com'], $rules($type))->passes());
        $this->assertTrue(Validator::make(['email' => 'invalid'], $rules($type))->fails());
        $this->assertTrue(Validator::make(['email' => 'BLOCKED@gmail.com'], $rules($type))->fails());
        $this->assertTrue(Validator::make(['email' => 'otherword@gmail.com'], $rules($type))->passes());
        $this->assertTrue(Validator::make(['email' => 'jane@gmail.com'], $rules($other))->fails());
        $this->assertTrue(Validator::make(['email' => 'blocked@example.edu'], $rules($other))->passes());
    }

    public static function peerTypes(): array
    {
        return [['academic'], ['employer']];
    }

    public function test_a_relaxed_route_cannot_be_used_to_store_or_update_the_other_peer_type(): void
    {
        $data = $this->peerData('academic');
        AppSetting::set('institutional_email_required_employer', '0');
        $this->actingAs($this->admin())->post(route('peer-records.store', 'employer'), $data)
            ->assertSessionHasErrors('peer_type');
        $this->assertDatabaseCount('peer_records', 0);
        $record = PeerRecord::create(array_replace($data, ['email' => 'previous@example.edu']));
        $this->put(route('peer-records.update', ['employer', $record]), array_replace($data, ['peer_type' => 'employer']))
            ->assertNotFound();
        $this->assertSame('previous@example.edu', $record->fresh()->email);
    }

    public static function inputPaths(): array
    {
        $cases = [];
        foreach (['academic', 'employer'] as $type) {
            foreach (['create', 'update', 'bulk-create', 'bulk-update', 'self', 'nominate'] as $path) {
                $cases[$type . '-' . $path] = [$type, $path];
            }
        }
        return $cases;
    }

    #[DataProvider('inputPaths')]
    public function test_every_form_honors_strict_relaxed_and_banned_keyword_settings(string $type, string $path): void
    {
        $data = $this->peerData($type);
        AppSetting::set('duplicate_email_enabled', '0');
        $this->actingAs($this->admin());
        $method = 'post';
        $payload = $data;
        $errorKey = 'email';
        if (in_array($path, ['self', 'nominate'], true)) {
            $link = SurveyLink::create(['token' => 'policy-' . $type . '-' . $path, 'peer_type' => $type, 'form_type' => $path, 'is_active' => true, 'survey_title' => 'Policy test']);
            $url = route('public.survey.store', $link->token);
            $payload += ['consent' => '1', 'submitter_first_name' => 'John', 'submitter_last_name' => 'Doe', 'submitter_email' => 'nominator@gmail.com'];
        } elseif (in_array($path, ['update', 'bulk-update'], true)) {
            $record = PeerRecord::create(array_replace($data, ['email' => 'previous@example.edu']));
            $method = 'put';
            $url = $path === 'update' ? route('peer-records.update', [$type, $record]) : route('peer-records.update-multiple', $type);
            if ($path === 'bulk-update') {
                $payload = ['rows' => [array_merge($data, ['id' => $record->id])]];
                $errorKey = 'rows.0.email';
            }
        } else {
            $url = $path === 'create' ? route('peer-records.store', $type) : route('peer-records.store-multiple', $type);
            if ($path === 'bulk-create') {
                $payload = ['rows' => [$data]];
                $errorKey = 'rows.0.email';
            }
        }

        $this->{$method}($url, $payload)->assertSessionHasErrors($errorKey);
        AppSetting::set('institutional_email_required_' . $type, '0');
        $this->{$method}($url, $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('peer_records', ['peer_type' => $type, 'email' => $data['email']]);

        AppSetting::set('banned_email_keywords_' . $type, 'jane');
        $this->{$method}($url, $payload)->assertSessionHasErrors($errorKey);
    }

    #[DataProvider('peerTypes')]
    public function test_excel_preview_reloads_policy_and_applies_banned_keywords_for_each_type(string $type): void
    {
        $data = $this->peerData($type);
        Storage::fake('local');
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['Year', 'Peer Type', 'Faculty', 'Title', 'First Name', 'Last Name', 'Job Title', 'Department', 'Institution', 'Country', 'Email', 'Broad Subject', 'Specific Subject', 'Phone', 'Notes', 'Faculty Contact Person', 'Position', 'Industry', 'Company', 'Territory'], escape: '');
        fputcsv($stream, [2026, $type, 'Test Faculty', 'Dr.', 'Jane', 'Smith', 'Professor', 'Computer Science', 'Example University', 'Indonesia', $data['email'], 'Engineering', 'Computer Science', $data['phone'], 'Test record', 'Faculty Contact', 'Manager', 'Technology', 'Example Company', 'Jakarta'], escape: '');
        rewind($stream);
        Storage::disk('local')->put('policy.csv', stream_get_contents($stream));
        fclose($stream);
        $service = new PeerImportPreviewService();
        $admin = $this->admin();
        $this->assertSame(1, $service->preview('policy.csv', $type, $admin, 2026)['invalid']);
        AppSetting::set('institutional_email_required_' . $type, '0');
        $preview = $service->preview('policy.csv', $type, $admin, 2026);
        $this->assertSame(1, $preview['valid'], json_encode($preview['rows']));
        AppSetting::set('banned_email_keywords_' . $type, 'GMAIL');
        $preview = $service->preview('policy.csv', $type, $admin, 2026);
        $this->assertSame(1, $preview['invalid']);
        $this->assertStringContainsString('gmail', implode(' ', $preview['rows'][0]['errors']));
        AppSetting::set('banned_email_keywords_' . $type, '');
        $this->assertSame(1, $service->preview('policy.csv', $type, $admin, 2026)['valid']);
    }
}
