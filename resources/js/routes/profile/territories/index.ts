import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/profile/territories',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::index
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:20
* @route '/profile/territories'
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
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::update
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:55
* @route '/profile/territories'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/profile/territories',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::update
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:55
* @route '/profile/territories'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::update
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:55
* @route '/profile/territories'
*/
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::update
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:55
* @route '/profile/territories'
*/
const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\TerritoriesManagement\Controllers\UserTerritoriesController::update
* @see src/Presentation/TerritoriesManagement/Controllers/UserTerritoriesController.php:55
* @route '/profile/territories'
*/
updateForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const territories = {
    index: Object.assign(index, index),
    update: Object.assign(update, update),
}

export default territories