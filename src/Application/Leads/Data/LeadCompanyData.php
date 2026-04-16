<?php

declare(strict_types=1);

namespace Src\Application\Leads\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
final class LeadCompanyData extends Data
{
    public function __construct(
        public int $id,
        public ?string $fingerprint,
        public string $name,
        public ?string $street,
        public ?string $city,
        public ?string $zip,
        public ?string $state,
        public ?string $stateCode,
        public ?string $country,
        public ?string $countryCode,
        public ?string $countryCode3,
        public ?string $phoneCode,
        public ?string $website,
        public ?string $sector,
        public ?string $intro,
        public ?string $xingUrl,
        public ?string $linkedinUrl,
        public ?string $cardUrl,
        public bool $isCustomer,
        public bool $isFavorite,
        public bool $isCompetitor,
        public ?int $matchedCustomerId,
        public ?string $notes
    ) {}
}
