<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\PeerRecord;

class PeerDuplicateChecker
{
    public const POLICY_ALLOW = 'allow';
    public const POLICY_STRICT = 'strict';
    public const POLICY_YEAR_GAP = 'year_gap';

    private ?string $resolvedPolicy = null;
    private ?string $resolvedScope = null;
    private ?int $resolvedYearGap = null;

    public function policy(): string
    {
        if ($this->resolvedPolicy !== null) {
            return $this->resolvedPolicy;
        }

        $policy = AppSetting::get('duplicate_email_policy');
        if (in_array($policy, [self::POLICY_ALLOW, self::POLICY_STRICT, self::POLICY_YEAR_GAP], true)) {
            return $this->resolvedPolicy = $policy;
        }

        // Keep existing installations compatible until an administrator saves
        // one of the explicit policies in the settings page.
        if (AppSetting::get('duplicate_email_enabled', '1') === '0') {
            return $this->resolvedPolicy = self::POLICY_ALLOW;
        }

        return $this->resolvedPolicy = (int) (AppSetting::get('duplicate_email_year_gap') ?? 0) <= 0
            ? self::POLICY_STRICT
            : self::POLICY_YEAR_GAP;
    }

    public function scope(): string
    {
        if ($this->resolvedScope !== null) {
            return $this->resolvedScope;
        }

        $scope = AppSetting::get('duplicate_email_scope', 'same_type');
        return $this->resolvedScope = in_array($scope, ['same_type', 'all_types'], true)
            ? $scope
            : 'same_type';
    }

    public function isEnabled(): bool
    {
        return $this->policy() !== self::POLICY_ALLOW;
    }

    public function conflictsWithinYears(?int $year, ?int $existingYear): bool
    {
        return match ($this->policy()) {
            self::POLICY_ALLOW => false,
            self::POLICY_STRICT => true,
            default => $year === null || $existingYear === null
                || abs($year - $existingYear) < $this->minimumYearGap(),
        };
    }

    private function minimumYearGap(): int
    {
        return $this->resolvedYearGap ??= max(1, (int) (AppSetting::get('duplicate_email_year_gap') ?? 1));
    }

    public function findConflictingEmail(string $peerType, string $email, ?int $year, ?int $ignoreId = null): ?PeerRecord
    {
        $normalizedEmail = $this->normalize($email);
        if (!$this->isEnabled() || $normalizedEmail === '') {
            return null;
        }

        $query = PeerRecord::query()
            ->when($this->scope() === 'same_type', fn($builder) => $builder->where('peer_type', $peerType))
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
            ->when($this->scope() === 'same_type', fn($builder) => $builder->where('peer_type', $peerType))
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
        if ($this->policy() === self::POLICY_STRICT || $year === null) {
            return $query->first();
        }

        return $query->get()->first(fn(PeerRecord $existing) => $this->conflictsWithinYears(
            $year,
            $existing->year === null ? null : (int) $existing->year
        ));
    }

    private function normalize(?string $value): string
    {
        return mb_strtolower(trim((string) $value));
    }
}
