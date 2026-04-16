<?php

declare(strict_types=1);

namespace Src\Application\Users\Commands\CreateInvitation;

use Illuminate\Support\Str;
use Src\Application\Bus\CommandHandler;
use Src\Domain\Users\Entities\Invitation;

final readonly class CreateInvitationHandler implements CommandHandler
{
    public function handle(CreateInvitationCommand $command): Invitation
    {
        $data = $command->data;

        // Generate unique token
        $token = Str::random(64);

        $invitation = Invitation::create([
            'email' => $data->email,
            'payload' => $data->payload,
            'token' => $token,
            'expires_at' => now()->addDays($data->expiresInDays),
        ]);

        return $invitation;
    }
}
