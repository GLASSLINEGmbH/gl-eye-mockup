import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/maps/routes',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::index
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:20
* @route '/maps/routes'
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
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::store
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:45
* @route '/maps/routes'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/maps/routes',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::store
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:45
* @route '/maps/routes'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::store
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:45
* @route '/maps/routes'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::store
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:45
* @route '/maps/routes'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::store
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:45
* @route '/maps/routes'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/maps/routes/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
show.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::show
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:135
* @route '/maps/routes/{id}'
*/
showForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::update
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:89
* @route '/maps/routes/{id}'
*/
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/maps/routes/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::update
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:89
* @route '/maps/routes/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::update
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:89
* @route '/maps/routes/{id}'
*/
update.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::update
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:89
* @route '/maps/routes/{id}'
*/
const updateForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::update
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:89
* @route '/maps/routes/{id}'
*/
updateForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::destroy
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:148
* @route '/maps/routes/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/maps/routes/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::destroy
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:148
* @route '/maps/routes/{id}'
*/
destroy.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::destroy
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:148
* @route '/maps/routes/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::destroy
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:148
* @route '/maps/routes/{id}'
*/
const destroyForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\PlannedRouteController::destroy
* @see src/Presentation/MapsManagement/Controllers/PlannedRouteController.php:148
* @route '/maps/routes/{id}'
*/
destroyForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const routes = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default routes