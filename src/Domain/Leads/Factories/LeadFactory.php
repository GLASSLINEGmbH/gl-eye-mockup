<?php

declare(strict_types=1);

namespace Src\Domain\Leads\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Leads\Entities\Lead;
use Src\Domain\Leads\Enums\LeadPriority;
use Src\Domain\Leads\Enums\LeadStatus;
use Src\Domain\Workspace\Entities\Workspace;

class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'company_id' => LeadCompanyFactory::new(),
            'contact_name' => $this->faker->name(),
            'contact_email' => $this->faker->safeEmail(),
            'contact_phone' => $this->faker->phoneNumber(),
            'status' => LeadStatus::NEW,
            'priority' => LeadPriority::MEDIUM,
            'is_blocked' => false,
            'manually_created' => true,
            'imported_at' => null,
        ];
    }

    public function status(LeadStatus $status): self
    {
        return $this->state([
            'status' => $status,
        ]);
    }

    public function priority(LeadPriority $priority): self
    {
        return $this->state([
            'priority' => $priority,
        ]);
    }

    public function blocked(bool $blocked = true, ?string $reason = null): self
    {
        return $this->state([
            'is_blocked' => $blocked,
            'block_reason' => $reason,
        ]);
    }

    public function converted(): self
    {
        return $this->state([
            'status' => LeadStatus::CONVERTED,
            'is_converted' => true,
        ]);
    }
}
