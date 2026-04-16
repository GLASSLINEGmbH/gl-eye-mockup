import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
export const show = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/catalog/system/{systemId}/category/{categoryId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
show.url = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            systemId: args[0],
            categoryId: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        systemId: args.systemId,
        categoryId: args.categoryId,
    }

    return show.definition.url
            .replace('{systemId}', parsedArgs.systemId.toString())
            .replace('{categoryId}', parsedArgs.categoryId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
show.get = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
show.head = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
const showForm = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showForm.get = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::show
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showForm.head = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

const category = {
    show: Object.assign(show, show),
}

export default category