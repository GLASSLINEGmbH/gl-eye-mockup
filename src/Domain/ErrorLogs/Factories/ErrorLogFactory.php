<?php

declare(strict_types=1);

namespace Src\Domain\ErrorLogs\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\ErrorLogs\Entities\ErrorLog;
use Src\Domain\ErrorLogs\Enums\ErrorLogSeverity;
use Src\Domain\ErrorLogs\Enums\ErrorLogStatus;

/**
 * Factory for creating ErrorLog instances for testing.
 *
 * @extends Factory<ErrorLog>
 */
class ErrorLogFactory extends Factory
{
    protected $model = ErrorLog::class;

    public function definition(): array
    {
        $file = fake()->randomElement([
            '/src/Presentation/CustomersManagement/Controllers/CustomerController.php',
            '/src/Application/Leads/Services/LeadService.php',
            '/src/Infrastructure/Catalog/Services/CatalogService.php',
            '/src/Domain/Users/Entities/User.php',
        ]);

        $exceptionClass = fake()->randomElement([
            'RuntimeException',
            'InvalidArgumentException',
            'Illuminate\\Database\\QueryException',
            'Symfony\\Component\\HttpKernel\\Exception\\HttpException',
            'App\\Exceptions\\CustomException',
        ]);

        $message = fake()->randomElement([
            'Call to undefined method',
            'SQLSTATE[23000]: Integrity constraint violation',
            'Class not found',
            'Undefined property',
            'Connection refused',
            'Maximum execution time exceeded',
        ]);

        $fingerprint = hash('sha256', $exceptionClass.$file.fake()->numberBetween(1, 500).$message);

        return [
            'severity' => fake()->randomElement(ErrorLogSeverity::cases()),
            'status' => ErrorLogStatus::New,
            'message' => $message.': '.fake()->sentence(),
            'exception_class' => $exceptionClass,
            'file' => base_path().$file,
            'line' => fake()->numberBetween(10, 500),
            'stack_trace' => $this->generateFakeStackTrace($file, $exceptionClass),
            'context' => [
                'request_id' => fake()->uuid(),
                'extra' => fake()->sentence(),
            ],
            'url' => fake()->url(),
            'method' => fake()->randomElement(['GET', 'POST', 'PUT', 'DELETE', 'PATCH']),
            'user_id' => null,
            'user_agent' => fake()->userAgent(),
            'ip_address' => fake()->ipv4(),
            'workspace_id' => null,
            'resolved_by' => null,
            'resolved_at' => null,
            'notes' => null,
            'fingerprint' => $fingerprint,
            'occurrences' => fake()->numberBetween(1, 100),
            'last_occurrence_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ];
    }

    /**
     * Generate a fake stack trace for testing.
     */
    private function generateFakeStackTrace(string $file, string $exceptionClass): string
    {
        $line = fake()->numberBetween(10, 500);

        return <<<TRACE
        #{$exceptionClass} in {$file}:{$line}
        Stack trace:
        #0 /vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php(151): Illuminate\\Pipeline\\Pipeline->then()
        #1 /vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php(117): Illuminate\\Foundation\\Http\\Kernel->sendRequestThroughRouter()
        #2 /public/index.php(55): Illuminate\\Foundation\\Http\\Kernel->handle()
        #3 {main}
        TRACE;
    }

    /**
     * Set error as critical severity.
     */
    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'severity' => ErrorLogSeverity::Critical,
        ]);
    }

    /**
     * Set error as error severity.
     */
    public function error(): static
    {
        return $this->state(fn (array $attributes) => [
            'severity' => ErrorLogSeverity::Error,
        ]);
    }

    /**
     * Set error as warning severity.
     */
    public function warning(): static
    {
        return $this->state(fn (array $attributes) => [
            'severity' => ErrorLogSeverity::Warning,
        ]);
    }

    /**
     * Set error as resolved.
     */
    public function resolved(?int $resolvedBy = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ErrorLogStatus::Resolved,
            'resolved_by' => $resolvedBy ?? \Src\Domain\Users\Entities\User::factory(),
            'resolved_at' => now(),
        ]);
    }

    /**
     * Set error as acknowledged.
     */
    public function acknowledged(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ErrorLogStatus::Acknowledged,
        ]);
    }

    /**
     * Set error as ignored.
     */
    public function ignored(?int $resolvedBy = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ErrorLogStatus::Ignored,
            'resolved_by' => $resolvedBy ?? \Src\Domain\Users\Entities\User::factory(),
            'resolved_at' => now(),
        ]);
    }

    /**
     * Assign to a specific user.
     */
    public function forUser(int $userId): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $userId,
        ]);
    }

    /**
     * Set specific fingerprint for grouping tests.
     */
    public function withFingerprint(string $fingerprint): static
    {
        return $this->state(fn (array $attributes) => [
            'fingerprint' => $fingerprint,
        ]);
    }

    /**
     * Created within the last 24 hours.
     */
    public function recent(): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => fake()->dateTimeBetween('-24 hours', 'now'),
            'last_occurrence_at' => fake()->dateTimeBetween('-24 hours', 'now'),
        ]);
    }

    /**
     * Created more than 30 days ago.
     */
    public function old(): static
    {
        return $this->state(fn (array $attributes) => [
            'created_at' => fake()->dateTimeBetween('-90 days', '-30 days'),
            'last_occurrence_at' => fake()->dateTimeBetween('-90 days', '-30 days'),
        ]);
    }
}
