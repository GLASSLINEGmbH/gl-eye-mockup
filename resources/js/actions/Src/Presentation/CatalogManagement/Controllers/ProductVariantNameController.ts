import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\ProductVariantNameController::update
* @see src/Presentation/CatalogManagement/Controllers/ProductVariantNameController.php:17
* @route '/catalog/variants/{variant}/name'
*/
export const update = (args: { variant: number | { id: number } } | [variant: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/catalog/variants/{variant}/name',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\ProductVariantNameController::update
* @see src/Presentation/CatalogManagement/Controllers/ProductVariantNameController.php:17
* @route '/catalog/variants/{variant}/name'
*/
update.url = (args: { variant: number | { id: number } } | [variant: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { variant: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { variant: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            variant: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        variant: typeof args.variant === 'object'
        ? args.variant.id
        : args.variant,
    }

    return update.definition.url
            .replace('{variant}', parsedArgs.variant.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\ProductVariantNameController::update
* @see src/Presentation/CatalogManagement/Controllers/ProductVariantNameController.php:17
* @route '/catalog/variants/{variant}/name'
*/
update.patch = (args: { variant: number | { id: number } } | [variant: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\ProductVariantNameController::update
* @see src/Presentation/CatalogManagement/Controllers/ProductVariantNameController.php:17
* @route '/catalog/variants/{variant}/name'
*/
const updateForm = (args: { variant: number | { id: number } } | [variant: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\ProductVariantNameController::update
* @see src/Presentation/CatalogManagement/Controllers/ProductVariantNameController.php:17
* @route '/catalog/variants/{variant}/name'
*/
updateForm.patch = (args: { variant: number | { id: number } } | [variant: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const ProductVariantNameController = { update }

export default ProductVariantNameController