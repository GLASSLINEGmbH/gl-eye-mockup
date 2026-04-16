<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\Users\Entities\User;

class ErrorLogSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have a user for resolution
        $admin = User::first() ?? User::factory()->create();

        // 1. Critical Errors Today (for dashboard "Critical Today" stat)
        ErrorLog::factory()
            ->count(5)
            ->critical()
            ->recent() // last 24h
            ->create([
                'message' => 'Payment Gateway Connection Timeout',
                'exception_class' => 'App\Exceptions\PaymentGatewayException',
            ]);

        // 2. High frequency recurring error
        ErrorLog::factory()
            ->count(1)
            ->error()
            ->recent()
            ->create([
                'message' => 'SQLSTATE[HY000]: General error: 1205 Lock wait timeout exceeded',
                'occurrences' => 42,
                'fingerprint' => 'lock_wait_timeout_fingerprint',
            ]);

        // 3. Resolved errors (for "Resolution Rate" stat)
        ErrorLog::factory()
            ->count(10)
            ->resolved($admin->id)
            ->create([
                'created_at' => now()->subDays(2),
                'resolved_at' => now()->subDay(),
            ]);

        // 4. Warning/Notice level chaos
        ErrorLog::factory()
            ->count(15)
            ->warning()
            ->create();

        // 5. Recent "New" errors from various users
        $users = User::limit(5)->get();
        if ($users->isNotEmpty()) {
            foreach ($users as $user) {
                ErrorLog::factory()->forUser($user->id)->create();
            }
        } else {
            ErrorLog::factory()->count(5)->create();
        }

        // 6. Old errors (to test date filtering)
        ErrorLog::factory()
            ->count(10)
            ->old()
            ->create();
    }
}
