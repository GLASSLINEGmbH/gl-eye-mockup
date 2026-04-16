<?php

declare(strict_types=1);

namespace Src\Presentation\CalendarManagement\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Src\Application\Calendar\Services\CalendarService;
use Src\Domain\Calendar\Entities\CalendarEvent;
use Src\Domain\Calendar\Enums\EventStatus;
use Src\Domain\Calendar\Enums\EventType;
use Src\Domain\Calendar\Enums\RecurrencePattern;
use Src\Presentation\CalendarManagement\Requests\StoreCalendarEventRequest;
use Src\Presentation\CalendarManagement\Requests\UpdateCalendarEventRequest;
use Src\Presentation\CalendarManagement\Resources\CalendarEventResource;

class CalendarEventController
{
    public function __construct(
        private CalendarService $calendarService
    ) {}

    /**
     * Display calendar view with events.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Get date range from query params (default to current month)
        $startDate = $request->input('start', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end', now()->endOfMonth()->toDateString());
        $view = $request->input('view', 'month');

        // Use Gantt-specific query when in Gantt view for proper eager loading
        if ($view === 'gantt') {
            $events = $this->calendarService->getEventsForGantt($user, $startDate, $endDate);
            $ganttUsers = $this->calendarService->extractGanttUsers($events);
            $eventsByUser = $this->calendarService->groupEventsByUser($events);
        } else {
            $events = $this->calendarService->getEventsForUser($user, $startDate, $endDate);
            $ganttUsers = [];
            $eventsByUser = [];
        }

        return Inertia::render('Calendar/Index', [
            'events' => CalendarEventResource::collection($events),
            'filters' => [
                'start' => $startDate,
                'end' => $endDate,
                'view' => $view,
            ],
            'ganttUsers' => $ganttUsers,
            'eventsByUser' => $eventsByUser,
            'eventTypes' => collect(EventType::cases())->map(fn ($type) => [
                'value' => $type->value,
                'label' => $type->label(),
                'color' => $type->color(),
            ]),
            'eventStatuses' => collect(EventStatus::cases())->map(fn ($status) => [
                'value' => $status->value,
                'label' => $status->label(),
                'color' => $status->color(),
            ]),
            'recurrencePatterns' => collect(RecurrencePattern::cases())->map(fn ($pattern) => [
                'value' => $pattern->value,
                'label' => $pattern->label(),
            ]),
            'users' => \Src\Domain\Users\Entities\User::query()
                ->select(['id', 'name', 'last_name'])
                ->active()
                ->get()
                ->map(fn ($u) => [
                    'id' => $u->id,
                    'name' => $u->name.' '.$u->last_name,
                ]),
        ]);
    }

    /**
     * Store a new calendar event.
     */
    public function store(StoreCalendarEventRequest $request): RedirectResponse
    {
        $event = $this->calendarService->createEvent(
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('calendar.index')
            ->with('success', __('calendar.event_created'));
    }

    /**
     * Display a single event.
     */
    public function show(CalendarEvent $event): Response
    {
        $this->authorize('view', $event);

        $event->load(['participants.participant', 'creator']);

        return Inertia::render('Calendar/Show', [
            'event' => new CalendarEventResource($event),
        ]);
    }

    /**
     * Update a calendar event.
     */
    public function update(UpdateCalendarEventRequest $request, CalendarEvent $event): RedirectResponse
    {
        $this->authorize('update', $event);

        $this->calendarService->updateEvent($event, $request->validated());

        return redirect()
            ->route('calendar.index')
            ->with('success', __('calendar.event_updated'));
    }

    /**
     * Delete a calendar event.
     */
    public function destroy(CalendarEvent $event): RedirectResponse
    {
        $this->authorize('delete', $event);

        $this->calendarService->deleteEvent($event);

        return redirect()
            ->route('calendar.index')
            ->with('success', __('calendar.event_deleted'));
    }

    /**
     * Authorize action using policy.
     */
    private function authorize(string $ability, CalendarEvent $event): void
    {
        if (! request()->user()->can($ability, $event)) {
            abort(403, 'Unauthorized action.');
        }
    }
}
