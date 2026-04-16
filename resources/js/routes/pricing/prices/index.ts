import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
export const update = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/pricing/{priceList}/prices/{price}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
update.url = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            priceList: args[0],
            price: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        priceList: args.priceList,
        price: args.price,
    }

    return update.definition.url
            .replace('{priceList}', parsedArgs.priceList.toString())
            .replace('{price}', parsedArgs.price.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
update.patch = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\PricingManagement\Controllers\PricingController::update
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
const updateForm = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see src/Presentation/PricingManagement/Controllers/PricingController.php:113
* @route '/pricing/{priceList}/prices/{price}'
*/
updateForm.patch = (args: { priceList: string | number, price: string | number } | [priceList: string | number, price: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const prices = {
    update: Object.assign(update, update),
}

export default prices