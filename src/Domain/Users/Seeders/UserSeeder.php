<?php

declare(strict_types=1);

namespace Src\Domain\Users\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Shared\ValueObjects\WorkspaceId;
use Src\Domain\Users\Entities\User;
use Src\Domain\Users\Enums\UserStatus;
use Src\Domain\Users\Repositories\UserRepositoryInterface;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $userRepository = app(UserRepositoryInterface::class);

        // Create a default admin user for login
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // Default password: 'password'
                'lang' => 'de',
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
                'receive_notifications' => true,
            ]
        );

        // Assign Super Admin role if it exists
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole && ! $user->roles()->where('role_id', $superAdminRole->id)->exists()) {
            $user->roles()->attach($superAdminRole->id);
        }

        // Super Admins automatically have access to all workspaces, just set the active one
        $workspaces = \Src\Domain\Workspace\Entities\Workspace::where('is_active', true)->get();

        if ($workspaces->isEmpty()) {
            $this->command->warn('⚠ Users: No workspaces found. User will not have workspace access.');
        } else {
            $firstWorkspace = $workspaces->first();

            // Set first workspace as active (Super Admin has automatic access to all)
            $userRepository->setActiveWorkspace(
                new \Src\Domain\Users\ValueObjects\UserId($user->id),
                new WorkspaceId($firstWorkspace->id)
            );

            $this->command->info('✓ Users: Super Admin user created with automatic access to all workspaces');
        }

        // Create a super admin user
        $superAdminUser = User::firstOrCreate(
            ['email' => 'super_admin@example.com'],
            [
                'name' => 'Super',
                'last_name' => 'Admin',
                'email' => 'super_admin@example.com',
                'password' => Hash::make('password'),
                'lang' => 'en',
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ]
        );

        // Assign Super Admin role
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole && ! $superAdminUser->roles()->where('role_id', $superAdminRole->id)->exists()) {
            $superAdminUser->roles()->attach($superAdminRole->id);
        }

        $this->command->info('✓ Users: Created super admin user (super_admin@example.com / password)');
    }
}
