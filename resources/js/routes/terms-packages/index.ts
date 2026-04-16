import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/terms-packages',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::index
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:32
* @route '/terms-packages'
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
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::store
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:46
* @route '/terms-packages'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/terms-packages',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::store
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:46
* @route '/terms-packages'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::store
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:46
* @route '/terms-packages'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::store
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:46
* @route '/terms-packages'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::store
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:46
* @route '/terms-packages'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::update
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:75
* @route '/terms-packages/{id}'
*/
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/terms-packages/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::update
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:75
* @route '/terms-packages/{id}'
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
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::update
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:75
* @route '/terms-packages/{id}'
*/
update.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::update
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:75
* @route '/terms-packages/{id}'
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
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::update
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:75
* @route '/terms-packages/{id}'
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
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::destroy
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:105
* @route '/terms-packages/{id}'
*/
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/terms-packages/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::destroy
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:105
* @route '/terms-packages/{id}'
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
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::destroy
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:105
* @route '/terms-packages/{id}'
*/
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::destroy
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:105
* @route '/terms-packages/{id}'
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
* @see \Src\Presentation\TermsPackagesManagement\Controllers\TermsPackageController::destroy
* @see src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController.php:105
* @route '/terms-packages/{id}'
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

const termsPackages = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default termsPackages