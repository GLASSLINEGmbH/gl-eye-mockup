import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/catalog/translations/attributes',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::index
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:22
* @route '/catalog/translations/attributes'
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
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:105
* @route '/catalog/translations/attributes'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/catalog/translations/attributes',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:105
* @route '/catalog/translations/attributes'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:105
* @route '/catalog/translations/attributes'
*/
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:105
* @route '/catalog/translations/attributes'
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
* @see \Src\Presentation\CatalogManagement\Controllers\AttributeTranslationController::update
* @see src/Presentation/CatalogManagement/Controllers/AttributeTranslationController.php:105
* @route '/catalog/translations/attributes'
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

const attributes = {
    index: Object.assign(index, index),
    update: Object.assign(update, update),
}

export default attributes