import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/maps/visits/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::show
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:161
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::update
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:116
* @route '/maps/visits/{id}'
*/
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/maps/visits/{id}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::update
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:116
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::update
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:116
* @route '/maps/visits/{id}'
*/
update.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::update
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:116
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::update
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:116
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::destroy
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:186
* @route '/maps/visits/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/maps/visits/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::destroy
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:186
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::destroy
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:186
* @route '/maps/visits/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::destroy
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:186
* @route '/maps/visits/{id}'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::destroy
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:186
* @route '/maps/visits/{id}'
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

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/customers/{id}/visit'
*/
const store47c71456a6df5e505fb7b69ffcfa3dbf = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store47c71456a6df5e505fb7b69ffcfa3dbf.url(args, options),
    method: 'post',
})

store47c71456a6df5e505fb7b69ffcfa3dbf.definition = {
    methods: ["post"],
    url: '/maps/customers/{id}/visit',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/customers/{id}/visit'
*/
store47c71456a6df5e505fb7b69ffcfa3dbf.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return store47c71456a6df5e505fb7b69ffcfa3dbf.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/customers/{id}/visit'
*/
store47c71456a6df5e505fb7b69ffcfa3dbf.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store47c71456a6df5e505fb7b69ffcfa3dbf.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/customers/{id}/visit'
*/
const store47c71456a6df5e505fb7b69ffcfa3dbfForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store47c71456a6df5e505fb7b69ffcfa3dbf.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/customers/{id}/visit'
*/
store47c71456a6df5e505fb7b69ffcfa3dbfForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store47c71456a6df5e505fb7b69ffcfa3dbf.url(args, options),
    method: 'post',
})

store47c71456a6df5e505fb7b69ffcfa3dbf.form = store47c71456a6df5e505fb7b69ffcfa3dbfForm
/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
const storeb0b51b6a1681dd120248de735ab52701 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeb0b51b6a1681dd120248de735ab52701.url(args, options),
    method: 'post',
})

storeb0b51b6a1681dd120248de735ab52701.definition = {
    methods: ["post"],
    url: '/maps/leads/{id}/visit',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
storeb0b51b6a1681dd120248de735ab52701.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return storeb0b51b6a1681dd120248de735ab52701.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
storeb0b51b6a1681dd120248de735ab52701.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeb0b51b6a1681dd120248de735ab52701.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
const storeb0b51b6a1681dd120248de735ab52701Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storeb0b51b6a1681dd120248de735ab52701.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::store
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:67
* @route '/maps/leads/{id}/visit'
*/
storeb0b51b6a1681dd120248de735ab52701Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storeb0b51b6a1681dd120248de735ab52701.url(args, options),
    method: 'post',
})

storeb0b51b6a1681dd120248de735ab52701.form = storeb0b51b6a1681dd120248de735ab52701Form

export const store = {
    '/maps/customers/{id}/visit': store47c71456a6df5e505fb7b69ffcfa3dbf,
    '/maps/leads/{id}/visit': storeb0b51b6a1681dd120248de735ab52701,
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
const indexf7483eef84d718fb699fe42294c82e18 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexf7483eef84d718fb699fe42294c82e18.url(args, options),
    method: 'get',
})

indexf7483eef84d718fb699fe42294c82e18.definition = {
    methods: ["get","head"],
    url: '/maps/customers/{id}/history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
indexf7483eef84d718fb699fe42294c82e18.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return indexf7483eef84d718fb699fe42294c82e18.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
indexf7483eef84d718fb699fe42294c82e18.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexf7483eef84d718fb699fe42294c82e18.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
indexf7483eef84d718fb699fe42294c82e18.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexf7483eef84d718fb699fe42294c82e18.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
const indexf7483eef84d718fb699fe42294c82e18Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: indexf7483eef84d718fb699fe42294c82e18.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
indexf7483eef84d718fb699fe42294c82e18Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: indexf7483eef84d718fb699fe42294c82e18.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/customers/{id}/history'
*/
indexf7483eef84d718fb699fe42294c82e18Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: indexf7483eef84d718fb699fe42294c82e18.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

indexf7483eef84d718fb699fe42294c82e18.form = indexf7483eef84d718fb699fe42294c82e18Form
/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
const index352900d8d0d6e4c03a0a7ed1909a1112 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index352900d8d0d6e4c03a0a7ed1909a1112.url(args, options),
    method: 'get',
})

index352900d8d0d6e4c03a0a7ed1909a1112.definition = {
    methods: ["get","head"],
    url: '/maps/leads/{id}/history',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
index352900d8d0d6e4c03a0a7ed1909a1112.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return index352900d8d0d6e4c03a0a7ed1909a1112.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
index352900d8d0d6e4c03a0a7ed1909a1112.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index352900d8d0d6e4c03a0a7ed1909a1112.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
index352900d8d0d6e4c03a0a7ed1909a1112.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index352900d8d0d6e4c03a0a7ed1909a1112.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
const index352900d8d0d6e4c03a0a7ed1909a1112Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index352900d8d0d6e4c03a0a7ed1909a1112.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
index352900d8d0d6e4c03a0a7ed1909a1112Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index352900d8d0d6e4c03a0a7ed1909a1112.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapVisitController::index
* @see src/Presentation/MapsManagement/Controllers/MapVisitController.php:33
* @route '/maps/leads/{id}/history'
*/
index352900d8d0d6e4c03a0a7ed1909a1112Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index352900d8d0d6e4c03a0a7ed1909a1112.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index352900d8d0d6e4c03a0a7ed1909a1112.form = index352900d8d0d6e4c03a0a7ed1909a1112Form

export const index = {
    '/maps/customers/{id}/history': indexf7483eef84d718fb699fe42294c82e18,
    '/maps/leads/{id}/history': index352900d8d0d6e4c03a0a7ed1909a1112,
}

const MapVisitController = { show, update, destroy, store, index }

export default MapVisitController