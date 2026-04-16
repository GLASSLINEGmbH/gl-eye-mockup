import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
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

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::store
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:86
* @route '/calendar/events'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/calendar/events',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::store
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:86
* @route '/calendar/events'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::store
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:86
* @route '/calendar/events'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::store
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:86
* @route '/calendar/events'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::store
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:86
* @route '/calendar/events'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
export const show = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/calendar/events/{event}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
show.url = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { event: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { event: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            event: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        event: typeof args.event === 'object'
        ? args.event.id
        : args.event,
    }

    return show.definition.url
            .replace('{event}', parsedArgs.event.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
show.get = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
show.head = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
const showForm = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
showForm.get = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::show
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:101
* @route '/calendar/events/{event}'
*/
showForm.head = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::update
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:115
* @route '/calendar/events/{event}'
*/
export const update = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/calendar/events/{event}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::update
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:115
* @route '/calendar/events/{event}'
*/
update.url = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { event: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { event: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            event: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        event: typeof args.event === 'object'
        ? args.event.id
        : args.event,
    }

    return update.definition.url
            .replace('{event}', parsedArgs.event.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::update
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:115
* @route '/calendar/events/{event}'
*/
update.put = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::update
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:115
* @route '/calendar/events/{event}'
*/
const updateForm = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::update
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:115
* @route '/calendar/events/{event}'
*/
updateForm.put = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::destroy
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:129
* @route '/calendar/events/{event}'
*/
export const destroy = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/calendar/events/{event}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::destroy
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:129
* @route '/calendar/events/{event}'
*/
destroy.url = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { event: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { event: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            event: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        event: typeof args.event === 'object'
        ? args.event.id
        : args.event,
    }

    return destroy.definition.url
            .replace('{event}', parsedArgs.event.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::destroy
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:129
* @route '/calendar/events/{event}'
*/
destroy.delete = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::destroy
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:129
* @route '/calendar/events/{event}'
*/
const destroyForm = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\CalendarManagement\Controllers\CalendarEventController::destroy
* @see src/Presentation/CalendarManagement/Controllers/CalendarEventController.php:129
* @route '/calendar/events/{event}'
*/
destroyForm.delete = (args: { event: number | { id: number } } | [event: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const CalendarEventController = { index, store, show, update, destroy }

export default CalendarEventController