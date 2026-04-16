import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:12
* @route '/reference-data/payment-terms'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/reference-data/payment-terms',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:12
* @route '/reference-data/payment-terms'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:12
* @route '/reference-data/payment-terms'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:12
* @route '/reference-data/payment-terms'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::store
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:12
* @route '/reference-data/payment-terms'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:30
* @route '/reference-data/payment-terms/{id}'
*/
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/reference-data/payment-terms/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:30
* @route '/reference-data/payment-terms/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:30
* @route '/reference-data/payment-terms/{id}'
*/
update.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:30
* @route '/reference-data/payment-terms/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::update
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:30
* @route '/reference-data/payment-terms/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:47
* @route '/reference-data/payment-terms/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/reference-data/payment-terms/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:47
* @route '/reference-data/payment-terms/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:47
* @route '/reference-data/payment-terms/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:47
* @route '/reference-data/payment-terms/{id}'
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
* @see \Src\Presentation\ReferenceDataManagement\Controllers\PaymentTermTypeController::destroy
* @see src/Presentation/ReferenceDataManagement/Controllers/PaymentTermTypeController.php:47
* @route '/reference-data/payment-terms/{id}'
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

const paymentTerms = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default paymentTerms