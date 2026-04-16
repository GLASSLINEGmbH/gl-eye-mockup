import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/catalog',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::index
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:25
* @route '/catalog'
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
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
export const showGeneralCategory = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showGeneralCategory.url(args, options),
    method: 'get',
})

showGeneralCategory.definition = {
    methods: ["get","head"],
    url: '/catalog/general-category/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
showGeneralCategory.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showGeneralCategory.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
showGeneralCategory.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showGeneralCategory.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
showGeneralCategory.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showGeneralCategory.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
const showGeneralCategoryForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showGeneralCategory.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
showGeneralCategoryForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showGeneralCategory.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showGeneralCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:39
* @route '/catalog/general-category/{id}'
*/
showGeneralCategoryForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showGeneralCategory.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showGeneralCategory.form = showGeneralCategoryForm

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
export const showSystem = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showSystem.url(args, options),
    method: 'get',
})

showSystem.definition = {
    methods: ["get","head"],
    url: '/catalog/system/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
showSystem.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showSystem.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
showSystem.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showSystem.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
showSystem.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showSystem.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
const showSystemForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showSystem.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
showSystemForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showSystem.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showSystem
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:110
* @route '/catalog/system/{id}'
*/
showSystemForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showSystem.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showSystem.form = showSystemForm

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
export const showCategory = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showCategory.url(args, options),
    method: 'get',
})

showCategory.definition = {
    methods: ["get","head"],
    url: '/catalog/system/{systemId}/category/{categoryId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showCategory.url = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions) => {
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

    return showCategory.definition.url
            .replace('{systemId}', parsedArgs.systemId.toString())
            .replace('{categoryId}', parsedArgs.categoryId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showCategory.get = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showCategory.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showCategory.head = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showCategory.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
const showCategoryForm = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showCategory.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showCategoryForm.get = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showCategory.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\CatalogManagement\Controllers\CatalogController::showCategory
* @see src/Presentation/CatalogManagement/Controllers/CatalogController.php:173
* @route '/catalog/system/{systemId}/category/{categoryId}'
*/
showCategoryForm.head = (args: { systemId: string | number, categoryId: string | number } | [systemId: string | number, categoryId: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showCategory.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showCategory.form = showCategoryForm

const CatalogController = { index, showGeneralCategory, showSystem, showCategory }

export default CatalogController