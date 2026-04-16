import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\CustomProductNameController::update
* @see src/Presentation/CatalogManagement/Controllers/CustomProductNameController.php:17
* @route '/catalog/custom-products/{customProductId}/name'
*/
export const update = (args: { customProductId: string | number } | [customProductId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/catalog/custom-products/{customProductId}/name',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CustomProductNameController::update
* @see src/Presentation/CatalogManagement/Controllers/CustomProductNameController.php:17
* @route '/catalog/custom-products/{customProductId}/name'
*/
update.url = (args: { customProductId: string | number } | [customProductId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { customProductId: args }
    }

    if (Array.isArray(args)) {
        args = {
            customProductId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        customProductId: args.customProductId,
    }

    return update.definition.url
            .replace('{customProductId}', parsedArgs.customProductId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CustomProductNameController::update
* @see src/Presentation/CatalogManagement/Controllers/CustomProductNameController.php:17
* @route '/catalog/custom-products/{customProductId}/name'
*/
update.patch = (args: { customProductId: string | number } | [customProductId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CustomProductNameController::update
* @see src/Presentation/CatalogManagement/Controllers/CustomProductNameController.php:17
* @route '/catalog/custom-products/{customProductId}/name'
*/
const updateForm = (args: { customProductId: string | number } | [customProductId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CustomProductNameController::update
* @see src/Presentation/CatalogManagement/Controllers/CustomProductNameController.php:17
* @route '/catalog/custom-products/{customProductId}/name'
*/
updateForm.patch = (args: { customProductId: string | number } | [customProductId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const CustomProductNameController = { update }

export default CustomProductNameController