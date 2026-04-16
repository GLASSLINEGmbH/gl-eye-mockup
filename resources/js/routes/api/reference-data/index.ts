import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:28
* @route '/api/reference-data/{type}'
*/
export const store = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/reference-data/{type}',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:28
* @route '/api/reference-data/{type}'
*/
store.url = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { type: args }
    }

    if (Array.isArray(args)) {
        args = {
            type: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        type: args.type,
    }

    return store.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:28
* @route '/api/reference-data/{type}'
*/
store.post = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:28
* @route '/api/reference-data/{type}'
*/
const storeForm = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:28
* @route '/api/reference-data/{type}'
*/
storeForm.post = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:62
* @route '/api/reference-data/{type}/{id}'
*/
export const update = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/api/reference-data/{type}/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:62
* @route '/api/reference-data/{type}/{id}'
*/
update.url = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            type: args[0],
            id: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        type: args.type,
        id: args.id,
    }

    return update.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:62
* @route '/api/reference-data/{type}/{id}'
*/
update.put = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:62
* @route '/api/reference-data/{type}/{id}'
*/
const updateForm = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:62
* @route '/api/reference-data/{type}/{id}'
*/
updateForm.put = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:83
* @route '/api/reference-data/{type}/{id}'
*/
export const destroy = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/reference-data/{type}/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:83
* @route '/api/reference-data/{type}/{id}'
*/
destroy.url = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            type: args[0],
            id: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        type: args.type,
        id: args.id,
    }

    return destroy.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:83
* @route '/api/reference-data/{type}/{id}'
*/
destroy.delete = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:83
* @route '/api/reference-data/{type}/{id}'
*/
const destroyForm = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\Api\ReferenceDataApiController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php:83
* @route '/api/reference-data/{type}/{id}'
*/
destroyForm.delete = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const referenceData = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default referenceData