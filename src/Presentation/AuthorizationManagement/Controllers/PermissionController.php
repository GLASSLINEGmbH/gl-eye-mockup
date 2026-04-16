<?php

namespace Src\Presentation\AuthorizationManagement\Controllers;

use Illuminate\Http\JsonResponse;
use Src\Domain\Authorization\Services\PermissionService;

class PermissionController
{
    public function __construct(
        protected PermissionService $permissionService
    ) {}

    public function index(): JsonResponse
    {
        // Return structured permissions for the UI matrix
        return response()->json([
            'grouped' => $this->permissionService->getGroupedPermissions(),
            'keys' => $this->permissionService->getAllPermissionKeys(),
        ]);
    }
}
