<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Src\Domain\Authorization\Entities\Role;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;

class ErwinUserSeeder extends Seeder
{
    public function run(): void
    {
        // Find or create user
        $user = User::firstOrCreate(
            ['email' => 'erwin.proskurin@glassline.de'],
            [
                'name' => 'Erwin',
                'last_name' => 'Proskurin',
                'password' => Hash::make('Marketing2024!'),
                'email_verified_at' => now(),
            ]
        );

        // Attach to all workspaces if not already attached
        $workspaces = Workspace::all();
        $existingWorkspaceIds = $user->workspaces->pluck('id')->toArray();
        $newWorkspaceIds = $workspaces->pluck('id')->diff($existingWorkspaceIds);

        if ($newWorkspaceIds->isNotEmpty()) {
            $user->workspaces()->attach($newWorkspaceIds);
        }

        // Set first workspace as active if none is set
        if ($workspaces->count() > 0) {
            $user->setActiveWorkspace($workspaces->first()->id);
        }

        // Assign Super Admin role for full system access
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if ($superAdminRole && ! $user->roles()->where('role_id', $superAdminRole->id)->exists()) {
            $user->roles()->attach($superAdminRole->id);
        }

        $this->command->info('✅ User ready!');
        $this->command->info('📧 Email: '.$user->email);
        $this->command->info('👤 Name: '.$user->name.' '.$user->last_name);
        $this->command->info('🏢 Workspaces: '.$user->workspaces->count().'/'.$workspaces->count());
        $this->command->info('🔐 Role: '.($superAdminRole && $user->roles->contains($superAdminRole) ? '✅ Super Admin (Full Access)' : '❌ None'));
    }
}
