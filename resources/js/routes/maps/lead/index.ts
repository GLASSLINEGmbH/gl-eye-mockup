import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::update
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/maps/leads/{id}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::update
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
update.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return update.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::update
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
update.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::update
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
const updateForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::update
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
updateForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::visit
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
export const visit = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: visit.url(args, options),
    method: 'post',
})

visit.definition = {
    methods: ["post"],
    url: '/maps/leads/{id}/visit',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::visit
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
visit.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return visit.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::visit
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
visit.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: visit.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::visit
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
const visitForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: visit.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::visit
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
visitForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: visit.url(args, options),
    method: 'post',
})

visit.form = visitForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
export const history = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
})

history.definition = {
    methods: ["get","head"],
    url: '/maps/leads/{id}/history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
history.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return history.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
history.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: history.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
history.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: history.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
const historyForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: history.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
historyForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: history.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::history
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
historyForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: history.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

history.form = historyForm

const lead = {
    update: Object.assign(update, update),
    visit: Object.assign(visit, visit),
    history: Object.assign(history, history),
}

export default lead