import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pricing',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::index
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:28
* @route '/pricing'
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
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/pricing/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::create
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:165
* @route '/pricing/create'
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
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::store
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:184
* @route '/pricing'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/pricing',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::store
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:184
* @route '/pricing'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::store
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:184
* @route '/pricing'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::store
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:184
* @route '/pricing'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::store
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:184
* @route '/pricing'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
export const show = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/pricing/{priceList}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
show.url = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { priceList: args }
    }

    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
    }

    return show.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
show.get = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
show.head = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
const showForm = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
showForm.get = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::show
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:40
* @route '/pricing/{priceList}'
*/
showForm.head = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
export const edit = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/pricing/{priceList}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
edit.url = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { priceList: args }
    }

    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
    }

    return edit.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
edit.get = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
edit.head = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
const editForm = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
editForm.get = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::edit
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:201
* @route '/pricing/{priceList}/edit'
*/
editForm.head = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:223
* @route '/pricing/{priceList}'
*/
export const update = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/pricing/{priceList}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:223
* @route '/pricing/{priceList}'
*/
update.url = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { priceList: args }
    }

    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
    }

    return update.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:223
* @route '/pricing/{priceList}'
*/
update.put = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:223
* @route '/pricing/{priceList}'
*/
const updateForm = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:223
* @route '/pricing/{priceList}'
*/
updateForm.put = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::destroy
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:241
* @route '/pricing/{priceList}'
*/
export const destroy = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/pricing/{priceList}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::destroy
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:241
* @route '/pricing/{priceList}'
*/
destroy.url = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { priceList: args }
    }

    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
    }

    return destroy.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::destroy
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:241
* @route '/pricing/{priceList}'
*/
destroy.delete = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::destroy
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:241
* @route '/pricing/{priceList}'
*/
const destroyForm = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::destroy
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:241
* @route '/pricing/{priceList}'
*/
destroyForm.delete = (args: { priceList: string | number } | [priceList: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updatePrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
export const updatePrice = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updatePrice.url(args, options),
    method: 'patch',
})

updatePrice.definition = {
    methods: ["patch"],
    url: '/pricing/{priceList}/prices/{price}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updatePrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
updatePrice.url = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
            price: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
        price: args.price,
    }

    return updatePrice.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace('{price}', parsedArgs.price.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updatePrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
updatePrice.patch = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updatePrice.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updatePrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
const updatePriceForm = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updatePrice.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updatePrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
updatePriceForm.patch = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updatePrice.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updatePrice.form = updatePriceForm

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updateCustomProductPrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
export const updateCustomProductPrice = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCustomProductPrice.url(args, options),
    method: 'patch',
})

updateCustomProductPrice.definition = {
    methods: ["patch"],
    url: '/pricing/{priceList}/custom-products/{customProduct}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updateCustomProductPrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
updateCustomProductPrice.url = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
            customProduct: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
        customProduct: args.customProduct,
    }

    return updateCustomProductPrice.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace('{customProduct}', parsedArgs.customProduct.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updateCustomProductPrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
updateCustomProductPrice.patch = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCustomProductPrice.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updateCustomProductPrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
const updateCustomProductPriceForm = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateCustomProductPrice.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::updateCustomProductPrice
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
updateCustomProductPriceForm.patch = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateCustomProductPrice.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateCustomProductPrice.form = updateCustomProductPriceForm

const PricingController = { index, create, store, show, edit, update, destroy, updatePrice, updateCustomProductPrice }

export default PricingController