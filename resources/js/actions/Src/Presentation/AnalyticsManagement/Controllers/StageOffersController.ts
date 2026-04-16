import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
export const index = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/dashboard/offers/stage/{stage}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
index.url = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { stage: args }
    }

    if (Array.isArray(args)) {
        args = {
            stage: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        stage: args.stage,
    }

    return index.definition.url
            .replace('{stage}', parsedArgs.stage.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
index.get = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
index.head = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
const indexForm = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
indexForm.get = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::index
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
indexForm.head = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

const StageOffersController = { index }

export default StageOffersController