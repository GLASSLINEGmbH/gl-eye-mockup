<?php

declare(strict_types=1);

namespace Src\Domain\Calendar\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Enums\EventSource;
use Src\Domain\Calendar\Enums\EventStatus;
use Src\Domain\Calendar\Enums\EventType;
use Src\Domain\Calendar\Enums\RecurrencePattern;
use Src\Domain\Users\Entities\User;
use Src\Domain\Workspace\Entities\Workspace;

/**
 * @extends Factory<CalendarEvent>
 */
class CalendarEventFactory extends Factory
{
    protected $model = CalendarEvent::class;

    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('now', '+30 days');
        $endsAt = (clone $startsAt)->modify('+'.fake()->numberBetween(1, 4).' hours');

        return [
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'location' => fake()->optional()->address(),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'all_day' => fake()->boolean(20),
            'color' => null, // Will use type default
            'status' => fake()->randomElement(EventStatus::cases()),
            'event_type' => fake()->randomElement(EventType::cases()),
            'custom_type_label' => null,
            'source_type' => EventSource::Manual,
            'source_id' => null,
            'recurrence_pattern' => RecurrencePattern::None,
            'recurrence_end_date' => null,
            'parent_event_id' => null,
            'created_by' => User::factory(),
            'workspace_id' => Workspace::factory(),
        ];
    }

    /**
     * Create a visit event.
     */
    public function visit(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => EventType::Visit,
            'source_type' => EventSource::VisitAuto,
        ]);
    }

    /**
     * Create a meeting event.
     */
    public function meeting(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => EventType::Meeting,
        ]);
    }

    /**
     * Create a call event.
     */
    public function call(): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => EventType::Call,
        ]);
    }

    /**
     * Create an "other" event with custom label.
     */
    public function other(?string $label = null): static
    {
        return $this->state(fn (array $attributes) => [
            'event_type' => EventType::Other,
            'custom_type_label' => $label ?? fake()->words(2, true),
        ]);
    }

    /**
     * Create a recurring event.
     */
    public function recurring(RecurrencePattern $pattern = RecurrencePattern::Weekly): static
    {
        return $this->state(fn (array $attributes) => [
            'recurrence_pattern' => $pattern,
            'recurrence_end_date' => fake()->dateTimeBetween('+1 month', '+6 months'),
        ]);
    }

    /**
     * Create a confirmed event.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatus::Confirmed,
        ]);
    }

    /**
     * Create an all-day event.
     */
    public function allDay(): static
    {
        $date = fake()->dateTimeBetween('now', '+30 days');
        $startOfDay = (clone $date)->setTime(0, 0, 0);
        $endOfDay = (clone $date)->setTime(23, 59, 59);

        return $this->state(fn (array $attributes) => [
            'all_day' => true,
            'starts_at' => $startOfDay,
            'ends_at' => $endOfDay,
        ]);
    }
}
