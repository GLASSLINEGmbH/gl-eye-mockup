import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/customers',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::index
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:30
* @route '/customers'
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
export const search = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

search.definition = {
    methods: ["get","head"],
    url: '/customers/search',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
search.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
search.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: search.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
const searchForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
searchForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/customers/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::create
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:101
* @route '/customers/create'
*/
createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create.form = createForm

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::store
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:115
* @route '/customers'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/customers',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::store
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:115
* @route '/customers'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::store
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:115
* @route '/customers'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::store
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:115
* @route '/customers'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::store
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:115
* @route '/customers'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
*/
export const show = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/customers/{customer}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
*/
show.get = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
*/
show.head = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
*/
const showForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
*/
showForm.get = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::show
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:159
* @route '/customers/{customer}'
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
export const edit = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/customers/{customer}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
edit.url = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{customer}', parsedArgs.customer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
edit.get = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
edit.head = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
const editForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
editForm.get = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::edit
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:181
* @route '/customers/{customer}/edit'
*/
editForm.head = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

edit.form = editForm

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::update
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:201
* @route '/customers/{customer}'
*/
export const update = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/customers/{customer}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::update
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:201
* @route '/customers/{customer}'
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::update
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:201
* @route '/customers/{customer}'
*/
update.put = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::update
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:201
* @route '/customers/{customer}'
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::update
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:201
* @route '/customers/{customer}'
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

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::destroy
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:240
* @route '/customers/{customer}'
*/
export const destroy = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/customers/{customer}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::destroy
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:240
* @route '/customers/{customer}'
*/
destroy.url = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{customer}', parsedArgs.customer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::destroy
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:240
* @route '/customers/{customer}'
*/
destroy.delete = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::destroy
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:240
* @route '/customers/{customer}'
*/
const destroyForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::destroy
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:240
* @route '/customers/{customer}'
*/
destroyForm.delete = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::restore
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:247
* @route '/customers/{customer}/restore'
*/
export const restore = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restore.url(args, options),
    method: 'post',
})

restore.definition = {
    methods: ["post"],
    url: '/customers/{customer}/restore',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::restore
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:247
* @route '/customers/{customer}/restore'
*/
restore.url = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return restore.definition.url
            .replace('{customer}', parsedArgs.customer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::restore
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:247
* @route '/customers/{customer}/restore'
*/
restore.post = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restore.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::restore
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:247
* @route '/customers/{customer}/restore'
*/
const restoreForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: restore.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::restore
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:247
* @route '/customers/{customer}/restore'
*/
restoreForm.post = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: restore.url(args, options),
    method: 'post',
})

restore.form = restoreForm

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::toggleStatus
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:254
* @route '/customers/{customer}/toggle-status'
*/
export const toggleStatus = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleStatus.url(args, options),
    method: 'post',
})

toggleStatus.definition = {
    methods: ["post"],
    url: '/customers/{customer}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::toggleStatus
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:254
* @route '/customers/{customer}/toggle-status'
*/
toggleStatus.url = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return toggleStatus.definition.url
            .replace('{customer}', parsedArgs.customer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::toggleStatus
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:254
* @route '/customers/{customer}/toggle-status'
*/
toggleStatus.post = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleStatus.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::toggleStatus
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:254
* @route '/customers/{customer}/toggle-status'
*/
const toggleStatusForm = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: toggleStatus.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerController::toggleStatus
* @see src/Presentation/CustomersManagement/Controllers/CustomerController.php:254
* @route '/customers/{customer}/toggle-status'
*/
toggleStatusForm.post = (args: { customer: string | number } | [customer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: toggleStatus.url(args, options),
    method: 'post',
})

toggleStatus.form = toggleStatusForm

const customers = {
    index: Object.assign(index, index),
    search: Object.assign(search, search),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    restore: Object.assign(restore, restore),
    toggleStatus: Object.assign(toggleStatus, toggleStatus),
}

export default customers