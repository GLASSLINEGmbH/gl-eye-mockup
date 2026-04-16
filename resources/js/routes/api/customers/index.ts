import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
export const search = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

search.definition = {
    methods: ["get","head"],
    url: '/api/customers/search',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
search.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
search.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: search.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
const searchForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
searchForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::search
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:132
* @route '/api/customers/search'
*/
searchForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

search.form = searchForm

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
export const show = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/customers/{customer}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
show.url = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { customer: args }
    }

    if (Array.isArray(args)) {
        args = {
            customer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        customer: args.customer,
    }

    return show.definition.url
            .replace('{customer}', parsedArgs.customer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
show.get = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
show.head = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
const showForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
showForm.get = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::show
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:116
* @route '/api/customers/{customer}'
*/
showForm.head = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::store
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:29
* @route '/api/customers'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/customers',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::store
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:29
* @route '/api/customers'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::store
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:29
* @route '/api/customers'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::store
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:29
* @route '/api/customers'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::store
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:29
* @route '/api/customers'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::update
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:73
* @route '/api/customers/{customer}'
*/
export const update = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/api/customers/{customer}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::update
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:73
* @route '/api/customers/{customer}'
*/
update.url = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { customer: args }
    }

    if (Array.isArray(args)) {
        args = {
            customer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        customer: args.customer,
    }

    return update.definition.url
            .replace('{customer}', parsedArgs.customer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::update
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:73
* @route '/api/customers/{customer}'
*/
update.put = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::update
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:73
* @route '/api/customers/{customer}'
*/
const updateForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\Api\CustomerApiController::update
* @see src/Presentation/CustomersManagement/Controllers/Api/CustomerApiController.php:73
* @route '/api/customers/{customer}'
*/
updateForm.put = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const customers = {
    search: Object.assign(search, search),
    show: Object.assign(show, show),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
}

export default customers