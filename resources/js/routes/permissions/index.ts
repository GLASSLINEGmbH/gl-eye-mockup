import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/permissions',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AuthorizationManagement\Controllers\PermissionController::index
* @see src/Presentation/AuthorizationManagement/Controllers/PermissionController.php:14
* @route '/permissions'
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

const permissions = {
    index: Object.assign(index, index),
}

export default permissions