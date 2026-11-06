<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\PeerRecord;

class PeerDuplicateChecker
{
    public function isEnabled(): bool
    {
        // Keep the existing policy until an administrator explicitly disables it.
        return AppSetting::get('duplicate_email_enabled', '1') !== '0';
    }

    public function findConflictingEmail(string $peerType, string $email, ?int $year, ?int $ignoreId = null): ?PeerRecord
    {
        $normalizedEmail = $this->normalize($email);
        if (!$this->isEnabled() || $normalizedEmail === '') {
            return null;
        }

        $query = PeerRecord::query()
            ->where('peer_type', $peerType)
            ->whereRaw('LOWER(TRIM(email)) = ?', [$normalizedEmail]);

        if ($ignoreId) {
            $query->whereKeyNot($ignoreId);
        }

        return $this->firstConflict($query, $year);
    }

    public function findConflictingIdentity(string $peerType, string $firstName, ?string $lastName, string $email, ?int $year, ?int $ignoreId = null): ?PeerRecord
    {
        $normalizedFirstName = $this->normalize($firstName);
        $normalizedEmail = $this->normalize($email);
        if (!$this->isEnabled() || $normalizedFirstName === '' || $normalizedEmail === '') {
            return null;
        }

        $query = PeerRecord::query()
            ->where('peer_type', $peerType)
            ->whereRaw('LOWER(TRIM(first_name)) = ?', [$normalizedFirstName])
            ->whereRaw("LOWER(TRIM(COALESCE(last_name, ''))) = ?", [$this->normalize($lastName)])
            ->whereRaw('LOWER(TRIM(email)) = ?', [$normalizedEmail]);

        if ($ignoreId) {
            $query->whereKeyNot($ignoreId);
        }

        return $this->firstConflict($query, $year);
    }

    private function firstConflict($query, ?int $year): ?PeerRecord
    {
        $gap = (int) (AppSetting::get('duplicate_email_year_gap') ?? 0);

        if ($gap <= 0) {
            return $query->first();
        }

        if ($year === null) {
            return $query->first();
        }

        return $query->get()->first(fn(PeerRecord $existing) => abs($year - $existing->year) < $gap);
    }

    private function normalize(?string $value): string
    {
        return mb_strtolower(trim((string) $value));
    }
}
