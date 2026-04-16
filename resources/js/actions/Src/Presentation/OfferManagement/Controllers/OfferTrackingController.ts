import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
export const pixel = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pixel.url(args, options),
    method: 'get',
})

pixel.definition = {
    methods: ["get","head"],
    url: '/offers/{offer}/tracking/pixel',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
pixel.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return pixel.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
pixel.get = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pixel.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
pixel.head = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pixel.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
const pixelForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pixel.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
pixelForm.get = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pixel.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferTrackingController::pixel
* @see src/Presentation/OfferManagement/Controllers/OfferTrackingController.php:13
* @route '/offers/{offer}/tracking/pixel'
*/
pixelForm.head = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pixel.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

pixel.form = pixelForm

const OfferTrackingController = { pixel }

export default OfferTrackingController