import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:37
* @route '/api/contact-partners'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/contact-partners',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:37
* @route '/api/contact-partners'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:37
* @route '/api/contact-partners'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:37
* @route '/api/contact-partners'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:37
* @route '/api/contact-partners'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:62
* @route '/api/contact-partners/{contactPartner}'
*/
export const update = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/api/contact-partners/{contactPartner}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:62
* @route '/api/contact-partners/{contactPartner}'
*/
update.url = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { contactPartner: args }
    }

    if (Array.isArray(args)) {
        args = {
            contactPartner: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        contactPartner: args.contactPartner,
    }

    return update.definition.url
            .replace('{contactPartner}', parsedArgs.contactPartner.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:62
* @route '/api/contact-partners/{contactPartner}'
*/
update.put = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:62
* @route '/api/contact-partners/{contactPartner}'
*/
const updateForm = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:62
* @route '/api/contact-partners/{contactPartner}'
*/
updateForm.put = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:89
* @route '/api/contact-partners/{contactPartner}'
*/
export const destroy = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/api/contact-partners/{contactPartner}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:89
* @route '/api/contact-partners/{contactPartner}'
*/
destroy.url = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { contactPartner: args }
    }

    if (Array.isArray(args)) {
        args = {
            contactPartner: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        contactPartner: args.contactPartner,
    }

    return destroy.definition.url
            .replace('{contactPartner}', parsedArgs.contactPartner.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:89
* @route '/api/contact-partners/{contactPartner}'
*/
destroy.delete = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:89
* @route '/api/contact-partners/{contactPartner}'
*/
const destroyForm = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\Api\ContactPartnerApiController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/Api/ContactPartnerApiController.php:89
* @route '/api/contact-partners/{contactPartner}'
*/
destroyForm.delete = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const contactPartners = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default contactPartners