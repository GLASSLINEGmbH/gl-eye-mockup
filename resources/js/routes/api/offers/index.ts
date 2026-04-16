import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
export const confirm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(args, options),
    method: 'post',
})

confirm.definition = {
    methods: ["post"],
    url: '/api/offers/{offer}/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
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
* @route '/api/offers/{offer}/confirm'
*/
confirm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
const confirmForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
confirmForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirm.url(args, options),
    method: 'post',
})

confirm.form = confirmForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
export const unconfirm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirm.url(args, options),
    method: 'post',
})

unconfirm.definition = {
    methods: ["post"],
    url: '/api/offers/{offer}/unconfirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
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
* @route '/api/offers/{offer}/unconfirm'
*/
unconfirm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
const unconfirmForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirm.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
unconfirmForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirm.url(args, options),
    method: 'post',
})

unconfirm.form = unconfirmForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
export const updateStep = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStep.url(args, options),
    method: 'post',
})

updateStep.definition = {
    methods: ["post"],
    url: '/api/offers/{offer}/step',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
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
* @route '/api/offers/{offer}/step'
*/
updateStep.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStep.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
const updateStepForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStep.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
updateStepForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStep.url(args, options),
    method: 'post',
})

updateStep.form = updateStepForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
export const my = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: my.url(options),
    method: 'get',
})

my.definition = {
    methods: ["get","head"],
    url: '/api/offers/my',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
my.url = (options?: RouteQueryOptions) => {
    return my.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
my.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: my.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
my.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: my.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
const myForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: my.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: my.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::my
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: my.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

my.form = myForm

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
export const pdf = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pdf.url(args, options),
    method: 'get',
})

pdf.definition = {
    methods: ["get","head"],
    url: '/api/offers/{offer}/pdf',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
pdf.url = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { offer: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { offer: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            offer: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        offer: typeof args.offer === 'object'
        ? args.offer.id
        : args.offer,
    }

    return pdf.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
pdf.get = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pdf.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
pdf.head = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pdf.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
const pdfForm = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pdf.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
pdfForm.get = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pdf.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferPdfController::pdf
* @see src/Presentation/OfferManagement/Controllers/OfferPdfController.php:11
* @route '/api/offers/{offer}/pdf'
*/
pdfForm.head = (args: { offer: number | { id: number } } | [offer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: pdf.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

pdf.form = pdfForm

const offers = {
    confirm: Object.assign(confirm, confirm),
    unconfirm: Object.assign(unconfirm, unconfirm),
    updateStep: Object.assign(updateStep, updateStep),
    my: Object.assign(my, my),
    pdf: Object.assign(pdf, pdf),
}

export default offers