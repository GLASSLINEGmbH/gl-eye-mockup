<?php

declare(strict_types=1);

namespace Src\Application\ContactPartners\Queries\GetContactPartnerInitialData;

use Src\Application\Bus\QueryHandler;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Enums\UserStatus;

final readonly class GetContactPartnerInitialDataHandler implements QueryHandler
{
    public function handle(GetContactPartnerInitialDataQuery $query): array
    {
        return [
            'availableUsers' => User::where('status', UserStatus::Active)->get(['id', 'name', 'last_name', 'email']),
        ];
    }
}
