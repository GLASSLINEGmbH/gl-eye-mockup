import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/contact-partners',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::index
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:48
* @route '/contact-partners'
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
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:111
* @route '/contact-partners'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/contact-partners',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:111
* @route '/contact-partners'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:111
* @route '/contact-partners'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:111
* @route '/contact-partners'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::store
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:111
* @route '/contact-partners'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
export const show = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/contact-partners/{contactPartner}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
show.url = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{contactPartner}', parsedArgs.contactPartner.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
show.get = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
show.head = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
const showForm = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
showForm.get = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::show
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:94
* @route '/contact-partners/{contactPartner}'
*/
showForm.head = (args: { contactPartner: string | number } | [contactPartner: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:153
* @route '/contact-partners/{contactPartner}'
*/
export const update = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/contact-partners/{contactPartner}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:153
* @route '/contact-partners/{contactPartner}'
*/
update.url = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { contactPartner: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { contactPartner: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            contactPartner: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        contactPartner: typeof args.contactPartner === 'object'
        ? args.contactPartner.id
        : args.contactPartner,
    }

    return update.definition.url
            .replace('{contactPartner}', parsedArgs.contactPartner.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:153
* @route '/contact-partners/{contactPartner}'
*/
update.put = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:153
* @route '/contact-partners/{contactPartner}'
*/
const updateForm = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::update
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:153
* @route '/contact-partners/{contactPartner}'
*/
updateForm.put = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:200
* @route '/contact-partners/{contactPartner}'
*/
export const destroy = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/contact-partners/{contactPartner}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:200
* @route '/contact-partners/{contactPartner}'
*/
destroy.url = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { contactPartner: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { contactPartner: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            contactPartner: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        contactPartner: typeof args.contactPartner === 'object'
        ? args.contactPartner.id
        : args.contactPartner,
    }

    return destroy.definition.url
            .replace('{contactPartner}', parsedArgs.contactPartner.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:200
* @route '/contact-partners/{contactPartner}'
*/
destroy.delete = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:200
* @route '/contact-partners/{contactPartner}'
*/
const destroyForm = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\ContactPartnersManagement\Controllers\ContactPartnerController::destroy
* @see src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController.php:200
* @route '/contact-partners/{contactPartner}'
*/
destroyForm.delete = (args: { contactPartner: number | { id: number } } | [contactPartner: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
}

export default contactPartners