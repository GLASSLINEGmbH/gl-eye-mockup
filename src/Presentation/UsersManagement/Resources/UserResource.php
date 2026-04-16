<?php

declare(strict_types=1);

namespace Src\Presentation\UsersManagement\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Src\Application\Users\Data\UserDTO;

/**
 * Resource for a single user.
 */
final class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(?Request $request = null): array
    {
        $user = $this->resource instanceof UserDTO
            ? $this->resource
            : UserDTO::fromEntity($this->resource);

        return [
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
            'department' => $user->departmentId ? [
                'id' => $user->departmentId,
                'name' => $user->departmentName ?? '', // Fallback
                'code' => '', // DTO doesn't have code
                'roles' => [],
            ] : null,
            'active_workspace_id' => $user->activeWorkspaceId,
            'workspace_ids' => $user->workspaceIds,
            'workspaces' => [], // DTO does not carry full workspaces yet.
            'avatar_url' => $user->avatarUrl,
            'last_login_at' => $user->lastLoginAt,
            'login_count' => $user->loginCount,
            'receive_notifications' => $user->receiveNotifications ?? false,
            'access_to_leads' => $user->accessToLeads ?? false,
            'territories' => $user->territories ?? [],
            'created_at' => $user->createdAt,
            'is_sales_representative' => in_array('Sales Representative', $user->roles) || in_array('sales_representative', $user->roles),
        ];
    }
}
