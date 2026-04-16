import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/dashboard/maps',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::index
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:23
* @route '/dashboard/maps'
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

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
export const sellerDetail = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sellerDetail.url(args, options),
    method: 'get',
})

sellerDetail.definition = {
    methods: ["get","head"],
    url: '/dashboard/maps/seller/{userId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerDetail.url = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { userId: args }
    }

    if (Array.isArray(args)) {
        args = {
            userId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        userId: args.userId,
    }

    return sellerDetail.definition.url
            .replace('{userId}', parsedArgs.userId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerDetail.get = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sellerDetail.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerDetail.head = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sellerDetail.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
const sellerDetailForm = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: sellerDetail.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerDetailForm.get = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: sellerDetail.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::sellerDetail
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerDetailForm.head = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: sellerDetail.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

sellerDetail.form = sellerDetailForm

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
export const exportData = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportData.url(options),
    method: 'get',
})

exportData.definition = {
    methods: ["get","head"],
    url: '/dashboard/maps/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportData.url = (options?: RouteQueryOptions) => {
    return exportData.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportData.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportData.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportData.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
const exportDataForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportDataForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportData
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportDataForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportData.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

exportData.form = exportDataForm

const MapsAnalyticsController = { index, sellerDetail, exportData }

export default MapsAnalyticsController