import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/workspaces',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::index
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:21
* @route '/workspaces'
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

const workspaces = {
    index: Object.assign(index, index),
}

export default workspaces