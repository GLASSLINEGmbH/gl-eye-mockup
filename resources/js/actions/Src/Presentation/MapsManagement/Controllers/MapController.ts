import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults, validateParameters } from './../../../../../wayfinder'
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
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
export const loadMapData = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loadMapData.url(options),
    method: 'get',
})

loadMapData.definition = {
    methods: ["get","head"],
    url: '/maps/load-data',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadMapData.url = (options?: RouteQueryOptions) => {
    return loadMapData.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadMapData.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loadMapData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadMapData.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: loadMapData.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
const loadMapDataForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: loadMapData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadMapDataForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: loadMapData.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::loadMapData
* @see src/Presentation/MapsManagement/Controllers/MapController.php:94
* @route '/maps/load-data'
*/
loadMapDataForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: loadMapData.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

loadMapData.form = loadMapDataForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
export const getMyActivity = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getMyActivity.url(args, options),
    method: 'get',
})

getMyActivity.definition = {
    methods: ["get","head"],
    url: '/maps/my-activity/{userId?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
getMyActivity.url = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return getMyActivity.definition.url
            .replace('{userId?}', parsedArgs.userId?.toString() ?? '')
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
getMyActivity.get = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getMyActivity.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
getMyActivity.head = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getMyActivity.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
const getMyActivityForm = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getMyActivity.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
getMyActivityForm.get = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getMyActivity.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getMyActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:246
* @route '/maps/my-activity/{userId?}'
*/
getMyActivityForm.head = (args?: { userId?: string | number } | [userId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getMyActivity.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

getMyActivity.form = getMyActivityForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
export const getGlobalActivity = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getGlobalActivity.url(options),
    method: 'get',
})

getGlobalActivity.definition = {
    methods: ["get","head"],
    url: '/maps/global-activity',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
getGlobalActivity.url = (options?: RouteQueryOptions) => {
    return getGlobalActivity.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
getGlobalActivity.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getGlobalActivity.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
getGlobalActivity.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getGlobalActivity.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
const getGlobalActivityForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getGlobalActivity.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
getGlobalActivityForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getGlobalActivity.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getGlobalActivity
* @see src/Presentation/MapsManagement/Controllers/MapController.php:322
* @route '/maps/global-activity'
*/
getGlobalActivityForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getGlobalActivity.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

getGlobalActivity.form = getGlobalActivityForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
export const getPointDetails = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPointDetails.url(args, options),
    method: 'get',
})

getPointDetails.definition = {
    methods: ["get","head"],
    url: '/maps/point-details/{id}/{type}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
getPointDetails.url = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions) => {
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

    return getPointDetails.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{type}', parsedArgs.type.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
getPointDetails.get = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getPointDetails.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
getPointDetails.head = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getPointDetails.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
const getPointDetailsForm = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getPointDetails.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
getPointDetailsForm.get = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getPointDetails.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getPointDetails
* @see src/Presentation/MapsManagement/Controllers/MapController.php:239
* @route '/maps/point-details/{id}/{type}'
*/
getPointDetailsForm.head = (args: { id: string | number, type: string | number } | [id: string | number, type: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getPointDetails.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

getPointDetails.form = getPointDetailsForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateCustomer
* @see src/Presentation/MapsManagement/Controllers/MapController.php:141
* @route '/maps/customers/{id}'
*/
export const updateCustomer = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCustomer.url(args, options),
    method: 'patch',
})

updateCustomer.definition = {
    methods: ["patch"],
    url: '/maps/customers/{id}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateCustomer
* @see src/Presentation/MapsManagement/Controllers/MapController.php:141
* @route '/maps/customers/{id}'
*/
updateCustomer.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return updateCustomer.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateCustomer
* @see src/Presentation/MapsManagement/Controllers/MapController.php:141
* @route '/maps/customers/{id}'
*/
updateCustomer.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCustomer.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateCustomer
* @see src/Presentation/MapsManagement/Controllers/MapController.php:141
* @route '/maps/customers/{id}'
*/
const updateCustomerForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateCustomer.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateCustomer
* @see src/Presentation/MapsManagement/Controllers/MapController.php:141
* @route '/maps/customers/{id}'
*/
updateCustomerForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateCustomer.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateCustomer.form = updateCustomerForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
export const getOffers = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getOffers.url(args, options),
    method: 'get',
})

getOffers.definition = {
    methods: ["get","head"],
    url: '/maps/customers/{id}/offers',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
getOffers.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return getOffers.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
getOffers.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getOffers.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
getOffers.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getOffers.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
const getOffersForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getOffers.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
getOffersForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getOffers.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::getOffers
* @see src/Presentation/MapsManagement/Controllers/MapController.php:210
* @route '/maps/customers/{id}/offers'
*/
getOffersForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: getOffers.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

getOffers.form = getOffersForm

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateLead
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
export const updateLead = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateLead.url(args, options),
    method: 'patch',
})

updateLead.definition = {
    methods: ["patch"],
    url: '/maps/leads/{id}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateLead
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
updateLead.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    if (Array.isArray(args)) {
        args = {
            id: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        id: args.id,
    }

    return updateLead.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateLead
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
updateLead.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateLead.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateLead
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
const updateLeadForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateLead.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\MapsManagement\Controllers\MapController::updateLead
* @see src/Presentation/MapsManagement/Controllers/MapController.php:179
* @route '/maps/leads/{id}'
*/
updateLeadForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateLead.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateLead.form = updateLeadForm

const MapController = { index, loadMapData, getMyActivity, getGlobalActivity, getPointDetails, updateCustomer, getOffers, updateLead }

export default MapController