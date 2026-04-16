import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import generalCategory from './general-category'
import system from './system'
import category from './category'
import translations from './translations'
import variants from './variants'
import customProducts from './custom-products'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/catalog',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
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

const catalog = {
    index: Object.assign(index, index),
    generalCategory: Object.assign(generalCategory, generalCategory),
    system: Object.assign(system, system),
    category: Object.assign(category, category),
    translations: Object.assign(translations, translations),
    variants: Object.assign(variants, variants),
    customProducts: Object.assign(customProducts, customProducts),
}

export default catalog