import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \Src\Presentation\Settings\Controllers\LocaleController::update
* @see src/Presentation/Settings/Controllers/LocaleController.php:17
* @route '/settings/locale'
*/
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/settings/locale',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\Settings\Controllers\LocaleController::update
* @see src/Presentation/Settings/Controllers/LocaleController.php:17
* @route '/settings/locale'
*/
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\Settings\Controllers\LocaleController::update
* @see src/Presentation/Settings/Controllers/LocaleController.php:17
* @route '/settings/locale'
*/
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

/**
* @see \Src\Presentation\Settings\Controllers\LocaleController::update
* @see src/Presentation/Settings/Controllers/LocaleController.php:17
* @route '/settings/locale'
*/
const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\Settings\Controllers\LocaleController::update
* @see src/Presentation/Settings/Controllers/LocaleController.php:17
* @route '/settings/locale'
*/
updateForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const locale = {
    update: Object.assign(update, update),
}

export default locale