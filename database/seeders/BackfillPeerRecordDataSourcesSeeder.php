<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class BackfillPeerRecordDataSourcesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['peer_records', 'upload_batches', 'audit_logs', 'faculties', 'users'] as $table) {
            if (!Schema::hasTable($table)) {
                throw new RuntimeException("Required table [{$table}] does not exist.");
            }
        }

        if (!Schema::hasColumn('peer_records', 'data_source')
            || !Schema::hasColumn('peer_records', 'upload_batch_id')
            || !Schema::hasColumn('peer_records', 'created_by')
            || !Schema::hasColumn('peer_records', 'created_at')
            || !Schema::hasColumn('peer_records', 'faculty_id')
            || !Schema::hasColumn('peer_records', 'submitter_email')
            || !Schema::hasColumn('peer_records', 'email')
            || !Schema::hasColumn('faculties', 'code')
            || !Schema::hasColumn('users', 'username')
            || !Schema::hasColumn('users', 'role')
            || !Schema::hasColumn('users', 'is_active')) {
            throw new RuntimeException('Peer record source tracking columns are missing.');
        }

        $updated = DB::transaction(function (): array {
            $drkkgAdmins = DB::table('users')
                ->where('username', 'drkkg')
                ->where('role', 'super_admin')
                ->where('is_active', true)
                ->pluck('id');

            if ($drkkgAdmins->count() !== 1) {
                throw new RuntimeException(
                    'Expected exactly one active super-admin account with username [drkkg].'
                );
            }

            $drkkgAdminId = (int) $drkkgAdmins->first();

            // A foreign-key reference to an existing upload batch is direct evidence
            // that the peer record came from an Excel import.
            $excel = DB::table('peer_records')
                ->whereIn('peer_type', ['academic', 'employer'])
                ->where('data_source', 'unknown')
                ->whereNotNull('upload_batch_id')
                ->whereExists(function ($query): void {
                    $query->selectRaw('1')
                        ->from('upload_batches')
                        ->whereColumn('upload_batches.id', 'peer_records.upload_batch_id');
                })
                ->update(['data_source' => 'excel_import']);

            // A creator plus the matching create_peer audit event identifies a
            // record created through SIPEER's internal web entry flow.
            $web = DB::table('peer_records')
                ->whereIn('peer_type', ['academic', 'employer'])
                ->where('data_source', 'unknown')
                ->whereNull('upload_batch_id')
                ->whereNotNull('created_by')
                ->whereExists(function ($query): void {
                    $query->selectRaw('1')
                        ->from('audit_logs')
                        ->where('audit_logs.entity_type', 'PeerRecord')
                        ->where('audit_logs.action', 'create_peer')
                        ->whereColumn('audit_logs.entity_id', 'peer_records.id');
                })
                ->update(['data_source' => 'web_manual']);

            // A public self-submission uses the peer's own email as the
            // submitter email. Keep this source distinct from staff web entry.
            $surveySelf = DB::table('peer_records')
                ->whereIn('peer_type', ['academic', 'employer'])
                ->where('data_source', 'unknown')
                ->whereNull('upload_batch_id')
                ->whereNull('created_by')
                ->whereNotNull('created_at')
                ->whereNotNull('submitter_email')
                ->whereRaw("TRIM(submitter_email) <> ''")
                ->whereRaw('LOWER(TRIM(submitter_email)) = LOWER(TRIM(email))')
                ->update(['data_source' => 'survey_self']);

            // Legacy DRKKG records were entered directly by staff in MySQL.
            // The audited legacy cohort is limited to its original ID range,
            // so later DRKKG records can never be backfilled by this rule.
            // These rows are assigned the DRKKG admin as their inputter while
            // retaining their existing null timestamps.
            $drkkgLegacy = DB::table('peer_records')
                ->whereIn('peer_type', ['academic', 'employer'])
                ->where('data_source', 'unknown')
                ->whereBetween('id', [1507, 7097])
                ->whereNull('upload_batch_id')
                ->whereNull('created_by')
                ->whereNull('created_at')
                ->whereExists(function ($query): void {
                    $query->selectRaw('1')
                        ->from('faculties')
                        ->whereColumn('faculties.id', 'peer_records.faculty_id')
                        ->where('faculties.code', 'DRKKG');
                })
                ->update([
                    'data_source' => 'web_manual',
                    'created_by' => $drkkgAdminId,
                ]);

            $remaining = DB::table('peer_records')
                ->whereIn('peer_type', ['academic', 'employer'])
                ->where('data_source', 'unknown')
                ->count();

            return [
                'excel_import' => $excel,
                'web_manual' => $web,
                'survey_self' => $surveySelf,
                'drkkg_legacy' => $drkkgLegacy,
                'drkkg_admin_id' => $drkkgAdminId,
                'remaining_unknown' => $remaining,
            ];
        });

        $this->command?->info(sprintf(
            'Updated %d records to excel_import, %d to web_manual, and %d to survey_self; %d legacy DRKKG records were attributed to admin drkkg (user ID %d).',
            $updated['excel_import'],
            $updated['web_manual'],
            $updated['survey_self'],
            $updated['drkkg_legacy'],
            $updated['drkkg_admin_id']
        ));
        $this->command?->warn(sprintf(
            '%d records remain unknown because the available batch/audit evidence is insufficient.',
            $updated['remaining_unknown']
        ));
    }
}
