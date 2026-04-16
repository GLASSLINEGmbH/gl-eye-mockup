import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
export const update = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/pricing/{priceList}/custom-products/{customProduct}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
update.url = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
            customProduct: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
        customProduct: args.customProduct,
    }

    return update.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace('{customProduct}', parsedArgs.customProduct.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
update.patch = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
const updateForm = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:139
* @route '/pricing/{priceList}/custom-products/{customProduct}'
*/
updateForm.patch = (args: { priceList: string | number, customProduct: string | number } | [priceList: string | number, customProduct: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const customProducts = {
    update: Object.assign(update, update),
}

export default customProducts