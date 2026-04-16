import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
export const show = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/api/offers/{offer}/pdf',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
show.url = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { offer: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: typeof args.offer === 'object'
        ? args.offer.id
        : args.offer,
    }

    return show.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
show.get = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
show.head = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
const showForm = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
showForm.get = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::show
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
showForm.head = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

const OfferPdfController = { show }

export default OfferPdfController