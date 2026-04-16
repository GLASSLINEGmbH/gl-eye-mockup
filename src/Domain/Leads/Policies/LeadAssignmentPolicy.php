<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Policies;

use Src\Domain\Leads\ValueObjects\CountryCode;
use Src\Domain\Leads\ValueObjects\PostalCode;

/**
 * Policy for auto-assigning leads to users based on postal code and country.
 *
 * This is a simplified implementation. In production, you would:
 * 1. Have a region-to-user mapping table
 * 2. Support multiple users per region
 * 3. Consider user workload/capacity
 */
final class LeadAssignmentPolicy
{
    /**
     * German postal code regions to user mapping.
     * First 2 digits of postal code -> user IDs.
     *
     * @var array<string, array<int>>
     */
    private array $germanRegions = [
        // North Germany
        '20' => [],
        '21' => [],
        '22' => [],
        '23' => [],
        '24' => [],
        '25' => [],
        // West Germany
        '40' => [],
        '41' => [],
        '42' => [],
        '44' => [],
        '45' => [],
        '46' => [],
        '47' => [],
        '48' => [],
        '50' => [],
        '51' => [],
        '52' => [],
        '53' => [],
        '54' => [],
        '55' => [],
        '56' => [],
        // South Germany
        '70' => [],
        '71' => [],
        '72' => [],
        '73' => [],
        '74' => [],
        '75' => [],
        '76' => [],
        '77' => [],
        '78' => [],
        '79' => [],
        '80' => [],
        '81' => [],
        '82' => [],
        '83' => [],
        '84' => [],
        '85' => [],
        '86' => [],
        '87' => [],
        '88' => [],
        '89' => [],
        '90' => [],
        '91' => [],
        '92' => [],
        '93' => [],
        '94' => [],
        '95' => [],
        '96' => [],
        '97' => [],
        // East Germany
        '01' => [],
        '02' => [],
        '03' => [],
        '04' => [],
        '06' => [],
        '07' => [],
        '08' => [],
        '09' => [],
        '10' => [],
        '12' => [],
        '13' => [],
        '14' => [],
        '15' => [],
        '16' => [],
        '17' => [],
        '18' => [],
        '19' => [],
        // Central Germany
        '30' => [],
        '31' => [],
        '32' => [],
        '33' => [],
        '34' => [],
        '35' => [],
        '36' => [],
        '37' => [],
        '38' => [],
        '39' => [],
        '60' => [],
        '61' => [],
        '63' => [],
        '64' => [],
        '65' => [],
        '66' => [],
    ];

    /**
     * Country code to user mapping.
     *
     * @var array<string, array<int>>
     */
    private array $countryAssignments = [
        'AT' => [], // Austria
        'CH' => [], // Switzerland
        'FR' => [], // France
        'IT' => [], // Italy
        'NL' => [], // Netherlands
        'BE' => [], // Belgium
        'PL' => [], // Poland
        'CZ' => [], // Czech Republic
    ];

    /**
     * Default users when no specific region match.
     *
     * @var array<int>
     */
    private array $defaultAssignees = []; // Default to empty

    /**
     * Resolve owner user IDs based on postal code and country.
     *
     * @return array<int> User IDs to assign
     */
    public function resolveOwners(PostalCode $postalCode, CountryCode $countryCode): array
    {
        $country = $countryCode->value();

        // German-speaking countries: use postal code regions
        if ($country === 'DE') {
            $prefix = substr($postalCode->value(), 0, 2);
            if (isset($this->germanRegions[$prefix]) && ! empty($this->germanRegions[$prefix])) {
                return $this->germanRegions[$prefix];
            }
        }

        // Other countries: use country-level assignment
        if (isset($this->countryAssignments[$country]) && ! empty($this->countryAssignments[$country])) {
            return $this->countryAssignments[$country];
        }

        // Fallback to default assignees
        // return $this->defaultAssignees;
        return []; // Do NOT auto-assign to anyone if no region match found. Let the scheduled job handle it properly with DB lookup.
    }

    /**
     * Set region mappings (for configuration from DB or config file).
     *
     * @param  array<string, array<int>>  $regions
     */
    public function setGermanRegions(array $regions): void
    {
        $this->germanRegions = array_merge($this->germanRegions, $regions);
    }

    /**
     * Set country mappings.
     *
     * @param  array<string, array<int>>  $assignments
     */
    public function setCountryAssignments(array $assignments): void
    {
        $this->countryAssignments = array_merge($this->countryAssignments, $assignments);
    }

    /**
     * Set default assignees.
     *
     * @param  array<int>  $userIds
     */
    public function setDefaultAssignees(array $userIds): void
    {
        $this->defaultAssignees = $userIds;
    }
}
