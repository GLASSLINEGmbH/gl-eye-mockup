<?php

declare(strict_types=1);

namespace Src\Presentation\UsersManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Inertia\Inertia;
use Src\Application\Users\Data\UserDTO;
use Src\Application\Users\Data\UserListDTO;

/**
 * Resource for Users Index page.
 *
 * Encapsulates the data structure for the Inertia Users/Index page,
 * following Inertia v2 patterns with deferred props and lazy evaluation.
 */
final class UsersIndexResource extends JsonResource
{
    public static function fromResult(
        UserListDTO $result,
        Request $request,
        array $can
    ): self {
        $data = [
            // Paginated users - match Laravel pagination format
            'users' => [
                'data' => $result->users,
                'current_page' => $result->currentPage,
                'last_page' => $result->lastPage,
                'per_page' => $result->perPage,
                'total' => $result->total,
                'from' => (($result->currentPage - 1) * $result->perPage) + 1,
                'to' => min($result->currentPage * $result->perPage, $result->total),
            ],

            // Applied filters - for URL state sync
            'filters' => [
                'search' => $request->input('search', ''),
                'status' => $request->input('status', ''),
                'role' => $request->input('role', ''),
                'position' => $request->input('position', ''),
                'department_id' => $request->input('department_id') ? (int) $request->input('department_id') : null,
                'per_page' => (int) $request->input('per_page', 20),
                'sort_by' => $request->input('sort_by', 'name'),
                'sort_direction' => $request->input('sort_direction', 'asc'),
            ],

            // Filter options - from query result
            'availableRoles' => fn () => $result->metadata['availableRoles'] ?? [],
            'availableStatuses' => fn () => ['active', 'inactive', 'suspended'],
            'availablePositions' => fn () => $result->metadata['availablePositions'] ?? [],

            // Stats - from query result
            'stats' => Inertia::defer(fn () => $result->metadata['stats'] ?? [
                'total' => 0,
                'active' => 0,
                'inactive' => 0,
                'pending_invitations' => 0,
            ]),

            // Open invitations - deferred
            // Open invitations - deferred
            'invitations' => Inertia::defer(
                fn () => \Src\Domain\Users\Entities\Invitation::where('expires_at', '>', now())
                    ->latest()
                    ->get()
                    ->map(function ($invitation) {
                        $payload = $invitation->payload;

                        return [
                            'id' => $invitation->id,
                            'email' => $invitation->email,
                            'first_name' => $payload['first_name'] ?? '',
                            'last_name' => $payload['last_name'] ?? '',
                            'full_name' => ($payload['first_name'] ?? '').' '.($payload['last_name'] ?? ''),
                            'department_id' => $payload['department_id'] ?? null,
                            'position' => $payload['position'] ?? null,
                            'roles' => $payload['roles'] ?? [],
                            'workspace_ids' => $payload['workspace_ids'] ?? [],
                            'expires_at' => $invitation->expires_at->toIso8601String(),
                            'created_at' => $invitation->created_at->toIso8601String(),
                            'status' => 'pending',
                            // Mock relationships for now, as Invitation table only has IDs in payload
                            'workspaces' => [], // Populate if possible, or fetch based on IDs. Frontend handles empty array.
                            'department' => null, // Frontend handles null department label
                        ];
                    })
            ),

            // Permissions
            'can' => $can,
        ];

        return new self($data);
    }

    public function toArray(?Request $request = null): array
    {
        $data = $this->resource;

        // Convert UserDTO objects to arrays
        if (isset($data['users']['data']) && is_array($data['users']['data'])) {
            $data['users']['data'] = array_map(function ($user) {
                return $user instanceof UserDTO
                    ? [
                        'id' => $user->id,
                        'first_name' => $user->name,
                        'last_name' => $user->lastName,
                        'full_name' => $user->fullName,
                        'email' => $user->email,
                        'status' => $user->status,
                        'locale' => $user->lang,
                        'roles' => $user->roles,
                        'position' => $user->position,
                        'department_id' => $user->departmentId,
                        'active_workspace_id' => $user->activeWorkspaceId,
                        'workspace_ids' => $user->workspaceIds,
                        'workspaces' => [], // DTO currently only carries IDs, not full objects
                        'avatar_url' => $user->avatarUrl,
                        'last_login_at' => $user->lastLoginAt,
                        'login_count' => $user->loginCount,
                        'receive_notifications' => $user->receiveNotifications,
                        'created_at' => $user->createdAt,
                    ]
                    : (array) $user;
            }, $data['users']['data']);
        }

        return $data;
    }
}
