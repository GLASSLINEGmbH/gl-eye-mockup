import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import events from './events'
/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/calendar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::index
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:29
* @route '/calendar'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

const calendar = {
    index: Object.assign(index, index),
    events: Object.assign(events, events),
}

export default calendar