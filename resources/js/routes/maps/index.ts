import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults, validateParameters } from './../../wayfinder'
import visit from './visit'
import customer from './customer'
import lead from './lead'
import routes from './routes'
/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/maps',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::index
* @see src/Presentation/MapsManagement/Controllers/MapController.php:44
* @route '/maps'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
export const loadData = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loadData.url(options),
    method: 'get',
})

loadData.definition = {
    methods: ["get","head"],
    url: '/maps/load-data',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadData.url = (options?: RouteQueryOptions) => {
    return loadData.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadData.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loadData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadData.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: loadData.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
const loadDataForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: loadData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadDataForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: loadData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadDataForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: loadData.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

loadData.form = loadDataForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
export const myActivity = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myActivity.url(args, options),
    method: 'get',
})

myActivity.definition = {
    methods: ["get","head"],
    url: '/maps/my-activity/{userId?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
myActivity.url = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { userId: args }
    }

    if (Array.isArray(args)) {
        args = {
            userId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    validateParameters(args, [
        "userId",
    ])

    const parsedArgs = {
        userId: args?.userId,
    }

    return myActivity.definition.url
            .replace('{userId?}', parsedArgs.userId?.toString() ?? '')
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
myActivity.get = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myActivity.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
myActivity.head = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: myActivity.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
const myActivityForm = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myActivity.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
myActivityForm.get = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myActivity.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::myActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
myActivityForm.head = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myActivity.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

myActivity.form = myActivityForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
export const globalActivity = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: globalActivity.url(options),
    method: 'get',
})

globalActivity.definition = {
    methods: ["get","head"],
    url: '/maps/global-activity',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
globalActivity.url = (options?: RouteQueryOptions) => {
    return globalActivity.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
globalActivity.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: globalActivity.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
globalActivity.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: globalActivity.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
const globalActivityForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: globalActivity.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
globalActivityForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: globalActivity.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::globalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
globalActivityForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: globalActivity.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

globalActivity.form = globalActivityForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
export const pointDetails = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pointDetails.url(args, options),
    method: 'get',
})

pointDetails.definition = {
    methods: ["get","head"],
    url: '/maps/point-details/{id}/{type}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
pointDetails.url = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            id: args[0],
            type: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
        type: args.type,
    }

    return pointDetails.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{type}', parsedArgs.type.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
pointDetails.get = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pointDetails.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
pointDetails.head = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pointDetails.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
const pointDetailsForm = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pointDetails.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
pointDetailsForm.get = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pointDetails.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::pointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
pointDetailsForm.head = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pointDetails.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

pointDetails.form = pointDetailsForm

const maps = {
    index: Object.assign(index, index),
    loadData: Object.assign(loadData, loadData),
    myActivity: Object.assign(myActivity, myActivity),
    globalActivity: Object.assign(globalActivity, globalActivity),
    pointDetails: Object.assign(pointDetails, pointDetails),
    visit: Object.assign(visit, visit),
    customer: Object.assign(customer, customer),
    lead: Object.assign(lead, lead),
    routes: Object.assign(routes, routes),
}

export default maps