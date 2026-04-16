<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Services;

use Src\Domain\Leads\ValueObjects\CompanyName;
use Src\Domain\Leads\ValueObjects\CountryCode;
use Src\Domain\Leads\ValueObjects\Fingerprint;
use Src\Domain\Leads\ValueObjects\PostalCode;

/**
 * Service to generate unique fingerprints for company deduplication.
 * Fingerprint = MD5(normalized_company_name + postal_code + country_code)
 */
final class CompanyFingerprintService
{
    /**
     * Build a fingerprint from company data.
     */
    public function buildFingerprint(
        CompanyName $companyName,
        PostalCode $postalCode,
        CountryCode $countryCode,
    ): Fingerprint {
        $normalizedName = $this->normalizeName($companyName->value());
        $normalizedPostal = $this->normalizePostalCode($postalCode->value());
        $normalizedCountry = strtoupper(trim($countryCode->value()));

        $raw = sprintf('%s|%s|%s', $normalizedName, $normalizedPostal, $normalizedCountry);
        $hash = md5($raw);

        return new Fingerprint($hash);
    }

    /**
     * Normalize company name for consistent fingerprinting.
     * - Lowercase
     * - Remove common legal suffixes (GmbH, AG, Inc, etc.)
     * - Remove special characters
     * - Collapse whitespace
     */
    private function normalizeName(string $name): string
    {
        $name = mb_strtolower($name);

        // Remove common legal suffixes
        $suffixes = [
            'gmbh', 'ag', 'ohg', 'kg', 'ug', 'gbr', 'e.k.', 'ek',
            'inc', 'llc', 'ltd', 'corp', 'corporation', 'company', 'co',
            's.a.', 'sa', 's.r.l.', 'srl', 'plc', 'pvt', 'bv', 'nv',
        ];
        foreach ($suffixes as $suffix) {
            $name = preg_replace('/\b'.preg_quote($suffix, '/').'\b/i', '', $name);
        }

        // Remove special characters, keep alphanumeric and spaces
        $name = preg_replace('/[^a-z0-9\s]/u', '', $name);

        // Collapse whitespace
        $name = preg_replace('/\s+/', ' ', $name);

        return trim($name);
    }

    /**
     * Normalize postal code.
     * - Uppercase
     * - Remove spaces and special characters
     */
    private function normalizePostalCode(string $postalCode): string
    {
        $postalCode = strtoupper($postalCode);
        $postalCode = preg_replace('/[^A-Z0-9]/', '', $postalCode);

        return $postalCode;
    }
}
