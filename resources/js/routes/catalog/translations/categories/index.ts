import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/catalog/translations/categories',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:21
* @route '/catalog/translations/categories'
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
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:42
* @route '/catalog/translations/categories'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/catalog/translations/categories',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:42
* @route '/catalog/translations/categories'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:42
* @route '/catalog/translations/categories'
*/
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:42
* @route '/catalog/translations/categories'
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
* @see \Src\Presentation\CatalogManagement\Controllers\CategoryTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/CategoryTranslationController.php:42
* @route '/catalog/translations/categories'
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

const categories = {
    index: Object.assign(index, index),
    update: Object.assign(update, update),
}

export default categories