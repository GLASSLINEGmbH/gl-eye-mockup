import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/error-logs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::index
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:31
* @route '/admin/error-logs'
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
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
export const statistics = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
})

statistics.definition = {
    methods: ["get","head"],
    url: '/admin/error-logs/statistics',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
statistics.url = (options?: RouteQueryOptions) => {
    return statistics.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
statistics.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: statistics.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
statistics.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: statistics.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
const statisticsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: statistics.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
statisticsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: statistics.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::statistics
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:131
* @route '/admin/error-logs/statistics'
*/
statisticsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: statistics.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

statistics.form = statisticsForm

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
*/
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/admin/error-logs/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
*/
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
*/
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
*/
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
*/
const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportMethod.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
*/
exportMethodForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: exportMethod.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::exportMethod
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:158
* @route '/admin/error-logs/export'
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

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::purge
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:225
* @route '/admin/error-logs/purge'
*/
export const purge = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: purge.url(options),
    method: 'delete',
})

purge.definition = {
    methods: ["delete"],
    url: '/admin/error-logs/purge',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::purge
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:225
* @route '/admin/error-logs/purge'
*/
purge.url = (options?: RouteQueryOptions) => {
    return purge.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::purge
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:225
* @route '/admin/error-logs/purge'
*/
purge.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: purge.url(options),
    method: 'delete',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::purge
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:225
* @route '/admin/error-logs/purge'
*/
const purgeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: purge.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::purge
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:225
* @route '/admin/error-logs/purge'
*/
purgeForm.delete = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: purge.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

purge.form = purgeForm

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
export const show = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/error-logs/{errorLog}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
show.url = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { errorLog: args }
    }

    if (Array.isArray(args)) {
        args = {
            errorLog: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        errorLog: args.errorLog,
    }

    return show.definition.url
            .replace('{errorLog}', parsedArgs.errorLog.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
show.get = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
show.head = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
const showForm = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
showForm.get = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::show
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:82
* @route '/admin/error-logs/{errorLog}'
*/
showForm.head = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::updateStatus
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:105
* @route '/admin/error-logs/{errorLog}/status'
*/
export const updateStatus = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

updateStatus.definition = {
    methods: ["patch"],
    url: '/admin/error-logs/{errorLog}/status',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::updateStatus
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:105
* @route '/admin/error-logs/{errorLog}/status'
*/
updateStatus.url = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { errorLog: args }
    }

    if (Array.isArray(args)) {
        args = {
            errorLog: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        errorLog: args.errorLog,
    }

    return updateStatus.definition.url
            .replace('{errorLog}', parsedArgs.errorLog.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::updateStatus
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:105
* @route '/admin/error-logs/{errorLog}/status'
*/
updateStatus.patch = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::updateStatus
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:105
* @route '/admin/error-logs/{errorLog}/status'
*/
const updateStatusForm = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStatus.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ErrorLogsManagement\Controllers\ErrorLogController::updateStatus
* @see src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController.php:105
* @route '/admin/error-logs/{errorLog}/status'
*/
updateStatusForm.patch = (args: { errorLog: string | number } | [errorLog: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStatus.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateStatus.form = updateStatusForm

const errorLogs = {
    index: Object.assign(index, index),
    statistics: Object.assign(statistics, statistics),
    export: Object.assign(exportMethod, exportMethod),
    purge: Object.assign(purge, purge),
    show: Object.assign(show, show),
    updateStatus: Object.assign(updateStatus, updateStatus),
}

export default errorLogs