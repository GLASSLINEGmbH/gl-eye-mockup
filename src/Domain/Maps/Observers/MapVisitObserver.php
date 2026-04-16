<?php

declare(strict_types=1);

namespace Src\Domain\Maps\Observers;

use Src\Application\Calendar\Services\CalendarService;
use Src\Domain\Maps\Entities\MapVisit;
use Src\Domain\Maps\Enums\MapShape;

final class MapVisitObserver
{
    /**
     * Handle the creating event to set is_external flag.
     */
    public function creating(MapVisit $visit): void
    {
        // Auto-set is_external based on user's role
        if ($visit->user_id && ! $visit->is_external) {
            $user = \Src\Domain\Users\Entities\User::find($visit->user_id);
            if ($user && $user->hasRole('External Sales Representative')) {
                $visit->is_external = true;
            }
        }
    }

    public function created(MapVisit $visit): void
    {
        $this->syncMapData($visit);

        // Skip calendar event creation if feature is disabled
        if (! config('features.calendar_enabled', false)) {
            return;
        }

        // Auto-create calendar event for the visit
        try {
            app(CalendarService::class)->createFromVisit($visit);
        } catch (\Throwable $e) {
            // Log but don't fail the visit creation
            \Log::warning('Failed to create calendar event from visit', [
                'visit_id' => $visit->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function updated(MapVisit $visit): void
    {
        $this->syncMapData($visit);

        // Skip calendar sync if feature is disabled
        if (! config('features.calendar_enabled', false)) {
            return;
        }

        // Sync calendar event with visit changes
        try {
            app(CalendarService::class)->syncFromVisit($visit);
        } catch (\Throwable $e) {
            \Log::warning('Failed to sync calendar event from visit', [
                'visit_id' => $visit->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function deleted(MapVisit $visit): void
    {
        $this->syncMapData($visit);
    }

    private function syncMapData(MapVisit $visit): void
    {
        $visitable = $visit->visitable;
        if (! $visitable) {
            return;
        }

        $latestVisit = MapVisit::where('visitable_type', get_class($visitable))
            ->where('visitable_id', $visitable->id)
            ->orderByDesc('visited_at')
            ->first();

        $mapData = $visitable->mapData()->firstOrCreate([]);

        if ($visit->isCustomerVisit()) {
            $mapData->update([
                'map_visited' => $latestVisit !== null,
                'map_last_visited_at' => $latestVisit?->visited_at,
                'map_shape' => $latestVisit ? $this->determineShape($latestVisit) : MapShape::Circle->value,
            ]);
        } elseif ($visit->isLeadVisit()) {
            $newShape = $latestVisit ? $this->determineShape($latestVisit) : MapShape::Circle->value;

            $updates = [
                'visited' => $latestVisit !== null,
                'last_visited_at' => $latestVisit?->visited_at,
                'shape' => $newShape,
            ];

            // Fix for shape comparison - handle enum casting if present on model
            $currentShape = $mapData->shape instanceof \BackedEnum ? $mapData->shape->value : $mapData->shape;

            if ($currentShape !== $newShape) {
                $updates['shape_changed_at'] = now();
            }

            $mapData->update($updates);
        }
    }

    private function determineShape(MapVisit $visit): string
    {
        if (! $visit->visited_at) {
            return MapShape::Circle->value;
        }

        // Visit older than 1 year → Square (degraded)
        if ($visit->visited_at->lt(now()->subYear())) {
            return MapShape::Square->value;
        }

        // Internal Sales Rep → Hexagon
        // External Sales Rep → Triangle
        if ($visit->is_external) {
            return MapShape::Triangle->value;
        }

        return MapShape::Hexagon->value;
    }
}
