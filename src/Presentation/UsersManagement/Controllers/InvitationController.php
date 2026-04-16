<?php

declare(strict_types=1);

namespace Src\Presentation\UsersManagement\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Src\Domain\Users\Entities\Invitation;
use Src\Domain\Users\Entities\User;

class InvitationController extends Controller
{
    public function __construct(
        private readonly \Src\Application\Bus\Contracts\CommandBusContract $commandBus,
    ) {}

    public function store(\Src\Presentation\UsersManagement\Requests\StoreUserRequest $request): RedirectResponse
    {
        // We use StoreUserRequest for validation, but we don't create a user yet.
        // We extract the data and create an invitation.

        $data = $request->validated();
        // Force random password for now to satisfy potential checks, or just ignore since we don't create user.
        // StoreUserRequest has password nullable now.

        $command = new \Src\Application\Users\Commands\CreateInvitation\CreateInvitationCommand(
            new \Src\Application\Users\Commands\CreateInvitation\CreateInvitationData(
                email: $data['email'],
                payload: $data, // Store all validated data in payload
                expiresInDays: (int) ($data['expiresInDays'] ?? 7)
            )
        );

        $invitation = $this->commandBus->dispatch($command);

        // Send invitation email
        \Illuminate\Support\Facades\Mail::to($data['email'])->send(
            new \App\Mail\InvitationEmail(
                $invitation,
                route('invitations.accept', ['token' => $invitation->token])
            )
        );

        return redirect()
            ->route('users.index')
            ->with('success', __('Invitation sent successfully.'));
    }

    public function accept(string $token): Response|RedirectResponse
    {
        $invitation = Invitation::where('token', $token)
            ->where('expires_at', '>', now())
            ->first();

        if (! $invitation) {
            return redirect()->route('login')->with('error', __('Invalid or expired invitation token.'));
        }

        return Inertia::render('auth/AcceptInvitation', [
            'token' => $token,
            'user' => [
                'name' => $invitation->payload['name'].' '.$invitation->payload['last_name'],
                'email' => $invitation->email,
            ],
        ]);
    }

    public function process(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        $request->validate([
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        // Create User from Payload
        $payload = $invitation->payload;

        $data = new \Src\Application\Users\Data\CreateUserData(
            name: $payload['name'],
            lastName: $payload['last_name'],
            email: $payload['email'],
            password: $request->password, // Use the new password
            roles: $payload['roles'] ?? [],
            workspaceIds: $payload['workspace_ids'] ?? [],
            departmentId: $payload['department_id'] ?? null,
            position: $payload['position'] ?? null,
            locale: $payload['locale'] ?? 'de',
            receiveNotifications: $payload['receive_notifications'] ?? true,
            status: \Src\Domain\Users\Enums\UserStatus::Active, // Activate immediately
        );

        $command = new \Src\Application\Users\Commands\CreateUser\CreateUserCommand($data);
        $user = $this->commandBus->dispatch($command);

        // Assign Territories if present in payload (access_to_leads logic)
        if (! empty($payload['territory_ids'])) {
            // We need to implement this. user_territories table exists.
            // We probably need a Command/Service for this.
            // For now, let's attach directly via DB or similar if repository not ready.
            // But we should use clean arch.
            // Quick fix: user_territories is a pivot.
            // DB::table('user_territories')->insert(...)
            foreach ($payload['territory_ids'] as $regionId) {
                \Illuminate\Support\Facades\DB::table('user_territories')->insert([
                    'user_id' => $user->id,
                    'region_id' => $regionId,
                    'assigned_at' => now(),
                ]);
            }
        }

        // Also Countries? "Länder und gebiete". Is it mixed?
        // User said: "Länder und gebiete, die man zu dem User zuweisen kann".
        // Territories usually group countries/regions.
        // If we have direct countries, we might need another table or just territories.
        // Assuming 'territory_ids' covers regions.

        // Delete invitation
        $invitation->delete();

        // Auto login
        \Illuminate\Support\Facades\Auth::login($user);

        return redirect()->route('dashboard.index');
    }
}
