import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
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
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
export const seller = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: seller.url(args, options),
    method: 'get',
})

seller.definition = {
    methods: ["get","head"],
    url: '/dashboard/maps/seller/{userId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
seller.url = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return seller.definition.url
            .replace('{userId}', parsedArgs.userId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
seller.get = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: seller.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
seller.head = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: seller.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
const sellerForm = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: seller.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerForm.get = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: seller.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::seller
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:43
* @route '/dashboard/maps/seller/{userId}'
*/
sellerForm.head = (args: { userId: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: seller.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

seller.form = sellerForm

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/dashboard/maps/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportMethod.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportMethodForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportMethod.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AnalyticsManagement\Controllers\MapsAnalyticsController::exportMethod
* @see src/Presentation/AnalyticsManagement/Controllers/MapsAnalyticsController.php:63
* @route '/dashboard/maps/export'
*/
exportMethodForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportMethod.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

exportMethod.form = exportMethodForm

const maps = {
    index: Object.assign(index, index),
    seller: Object.assign(seller, seller),
    export: Object.assign(exportMethod, exportMethod),
}

export default maps