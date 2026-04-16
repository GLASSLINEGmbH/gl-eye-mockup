import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
*/
export const search = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

search.definition = {
    methods: ["get","head"],
    url: '/leads/search',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
*/
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
*/
search.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
*/
search.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: search.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
*/
const searchForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
*/
searchForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: search.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadSearchController::search
* @see src/Presentation/LeadsManagement/Controllers/LeadSearchController.php:25
* @route '/leads/search'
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

const LeadSearchController = { search }

export default LeadSearchController