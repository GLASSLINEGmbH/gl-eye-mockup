<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $permissions = [
            ['resource' => 'leads', 'action' => 'view-any', 'description' => 'View Leads'],
            ['resource' => 'leads', 'action' => 'create', 'description' => 'Create Leads'],
            ['resource' => 'leads', 'action' => 'update', 'description' => 'Edit Leads'],
            ['resource' => 'leads', 'action' => 'delete', 'description' => 'Delete Leads'],
        ];

        $roleIds = [1, 2]; // Super Admin, Admin

        foreach ($permissions as $perm) {
            $permId = DB::table('permissions')->insertGetId([
                'resource' => $perm['resource'],
                'action' => $perm['action'],
                'description' => $perm['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($roleIds as $roleId) {
                DB::table('permission_assignments')->insert([
                    'permission_id' => $permId,
                    'assignable_type' => 'role',
                    'assignable_id' => $roleId,
                    'granted' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $permissions = [
            ['resource' => 'leads', 'action' => 'view-any'],
            ['resource' => 'leads', 'action' => 'create'],
            ['resource' => 'leads', 'action' => 'update'],
            ['resource' => 'leads', 'action' => 'delete'],
        ];

        foreach ($permissions as $perm) {
            $permId = DB::table('permissions')
                ->where('resource', $perm['resource'])
                ->where('action', $perm['action'])
                ->value('id');

            if ($permId) {
                DB::table('permission_assignments')->where('permission_id', $permId)->delete();
                DB::table('permissions')->where('id', $permId)->delete();
            }
        }
    }
};
