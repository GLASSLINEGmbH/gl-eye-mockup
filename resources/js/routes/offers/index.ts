import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import tracking from './tracking'
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/offers',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::index
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:28
* @route '/offers'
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
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/offers/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::create
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:90
* @route '/offers/create'
*/
createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create.form = createForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::store
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:132
* @route '/offers'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/offers',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::store
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:132
* @route '/offers'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::store
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:132
* @route '/offers'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::store
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:132
* @route '/offers'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::store
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:132
* @route '/offers'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
export const myOffers = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myOffers.url(options),
    method: 'get',
})

myOffers.definition = {
    methods: ["get","head"],
    url: '/offers/my',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers.url = (options?: RouteQueryOptions) => {
    return myOffers.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myOffers.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: myOffers.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
const myOffersForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffersForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffersForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

myOffers.form = myOffersForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
export const show = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/offers/{offer}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
show.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return show.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
show.get = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
show.head = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
const showForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
showForm.get = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::show
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:390
* @route '/offers/{offer}'
*/
showForm.head = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
export const edit = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/offers/{offer}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
edit.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return edit.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
edit.get = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
edit.head = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
const editForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
editForm.get = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::edit
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:95
* @route '/offers/{offer}/edit'
*/
editForm.head = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: edit.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

edit.form = editForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::update
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
export const update = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/offers/{offer}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::update
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
update.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return update.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::update
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
update.put = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::update
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
const updateForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::update
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
updateForm.put = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
export const updateStep = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStep.url(args, options),
    method: 'post',
})

updateStep.definition = {
    methods: ["post"],
    url: '/offers/{offer}/step',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
updateStep.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return updateStep.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
updateStep.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStep.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
const updateStepForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStep.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
updateStepForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStep.url(args, options),
    method: 'post',
})

updateStep.form = updateStepForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
export const confirm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(args, options),
    method: 'post',
})

confirm.definition = {
    methods: ["post"],
    url: '/offers/{offer}/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
confirm.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return confirm.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
confirm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
const confirmForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
confirmForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirm.url(args, options),
    method: 'post',
})

confirm.form = confirmForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
export const unconfirm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirm.url(args, options),
    method: 'post',
})

unconfirm.definition = {
    methods: ["post"],
    url: '/offers/{offer}/unconfirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
unconfirm.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return unconfirm.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
unconfirm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
const unconfirmForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
unconfirmForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirm.url(args, options),
    method: 'post',
})

unconfirm.form = unconfirmForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::send
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:452
* @route '/offers/{offer}/send'
*/
export const send = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(args, options),
    method: 'post',
})

send.definition = {
    methods: ["post"],
    url: '/offers/{offer}/send',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::send
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:452
* @route '/offers/{offer}/send'
*/
send.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return send.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::send
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:452
* @route '/offers/{offer}/send'
*/
send.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: send.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::send
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:452
* @route '/offers/{offer}/send'
*/
const sendForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: send.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::send
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:452
* @route '/offers/{offer}/send'
*/
sendForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: send.url(args, options),
    method: 'post',
})

send.form = sendForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateSalesStage
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:480
* @route '/offers/{offer}/sales-stage'
*/
export const updateSalesStage = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateSalesStage.url(args, options),
    method: 'patch',
})

updateSalesStage.definition = {
    methods: ["patch"],
    url: '/offers/{offer}/sales-stage',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateSalesStage
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:480
* @route '/offers/{offer}/sales-stage'
*/
updateSalesStage.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return updateSalesStage.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateSalesStage
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:480
* @route '/offers/{offer}/sales-stage'
*/
updateSalesStage.patch = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateSalesStage.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateSalesStage
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:480
* @route '/offers/{offer}/sales-stage'
*/
const updateSalesStageForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateSalesStage.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateSalesStage
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:480
* @route '/offers/{offer}/sales-stage'
*/
updateSalesStageForm.patch = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateSalesStage.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateSalesStage.form = updateSalesStageForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::destroy
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
export const destroy = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/offers/{offer}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::destroy
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
destroy.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: args.offer,
    }

    return destroy.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::destroy
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
destroy.delete = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::destroy
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
const destroyForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::destroy
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/{offer}'
*/
destroyForm.delete = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const offers = {
    tracking: Object.assign(tracking, tracking),
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    myOffers: Object.assign(myOffers, myOffers),
    show: Object.assign(show, show),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    updateStep: Object.assign(updateStep, updateStep),
    confirm: Object.assign(confirm, confirm),
    unconfirm: Object.assign(unconfirm, unconfirm),
    send: Object.assign(send, send),
    updateSalesStage: Object.assign(updateSalesStage, updateSalesStage),
    destroy: Object.assign(destroy, destroy),
}

export default offers