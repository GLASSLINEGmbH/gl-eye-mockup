import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import offers from './offers'
import maps from './maps'
/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\AnalyticsDashboardController::index
* @see src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController.php:29
* @route '/dashboard'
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

const dashboard = {
    index: Object.assign(index, index),
    offers: Object.assign(offers, offers),
    maps: Object.assign(maps, maps),
}

export default dashboard