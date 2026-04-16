import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
export const search = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

search.definition = {
    methods: ["get","head"],
    url: '/customers/search',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
search.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
search.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: search.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
const searchForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
searchForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\CustomersManagement\Controllers\CustomerSearchController::search
* @see src/Presentation/CustomersManagement/Controllers/CustomerSearchController.php:25
* @route '/customers/search'
*/
searchForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

search.form = searchForm

const CustomerSearchController = { search }

export default CustomerSearchController