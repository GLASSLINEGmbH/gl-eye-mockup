import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::switchMethod
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:30
* @route '/workspace/switch'
*/
export const switchMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
})

switchMethod.definition = {
    methods: ["post"],
    url: '/workspace/switch',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::switchMethod
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:30
* @route '/workspace/switch'
*/
switchMethod.url = (options?: RouteQueryOptions) => {
    return switchMethod.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::switchMethod
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:30
* @route '/workspace/switch'
*/
switchMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::switchMethod
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:30
* @route '/workspace/switch'
*/
const switchMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: switchMethod.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\WorkspaceManagement\Controllers\WorkspaceController::switchMethod
* @see src/Presentation/WorkspaceManagement/Controllers/WorkspaceController.php:30
* @route '/workspace/switch'
*/
switchMethodForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: switchMethod.url(options),
    method: 'post',
})

switchMethod.form = switchMethodForm

const workspace = {
    switch: Object.assign(switchMethod, switchMethod),
}

export default workspace