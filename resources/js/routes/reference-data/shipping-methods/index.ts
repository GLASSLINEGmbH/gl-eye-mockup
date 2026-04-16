import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:12
* @route '/reference-data/shipping-methods'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/reference-data/shipping-methods',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:12
* @route '/reference-data/shipping-methods'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:12
* @route '/reference-data/shipping-methods'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:12
* @route '/reference-data/shipping-methods'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:12
* @route '/reference-data/shipping-methods'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:29
* @route '/reference-data/shipping-methods/{id}'
*/
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/reference-data/shipping-methods/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:29
* @route '/reference-data/shipping-methods/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:29
* @route '/reference-data/shipping-methods/{id}'
*/
update.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:29
* @route '/reference-data/shipping-methods/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:29
* @route '/reference-data/shipping-methods/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:45
* @route '/reference-data/shipping-methods/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/reference-data/shipping-methods/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:45
* @route '/reference-data/shipping-methods/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:45
* @route '/reference-data/shipping-methods/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:45
* @route '/reference-data/shipping-methods/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\ShippingMethodTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodTypeController.php:45
* @route '/reference-data/shipping-methods/{id}'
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

const shippingMethods = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default shippingMethods