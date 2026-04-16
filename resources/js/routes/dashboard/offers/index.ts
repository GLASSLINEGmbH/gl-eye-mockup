import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
export const stage = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stage.url(args, options),
    method: 'get',
})

stage.definition = {
    methods: ["get","head"],
    url: '/dashboard/offers/stage/{stage}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
stage.url = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return stage.definition.url
            .replace('{stage}', parsedArgs.stage.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
stage.get = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stage.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
stage.head = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stage.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
const stageForm = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stage.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
stageForm.get = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stage.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\StageOffersController::stage
* @see src/Presentation/AnalyticsManagement/Controllers/StageOffersController.php:28
* @route '/dashboard/offers/stage/{stage}'
*/
stageForm.head = (args: { stage: string | number } | [stage: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: stage.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

stage.form = stageForm

const offers = {
    stage: Object.assign(stage, stage),
}

export default offers