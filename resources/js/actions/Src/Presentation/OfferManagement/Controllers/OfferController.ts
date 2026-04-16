import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
const confirmc6c195225ff0b8c75283212ca376c512 = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirmc6c195225ff0b8c75283212ca376c512.url(args, options),
    method: 'post',
})

confirmc6c195225ff0b8c75283212ca376c512.definition = {
    methods: ["post"],
    url: '/api/offers/{offer}/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
confirmc6c195225ff0b8c75283212ca376c512.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return confirmc6c195225ff0b8c75283212ca376c512.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
confirmc6c195225ff0b8c75283212ca376c512.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirmc6c195225ff0b8c75283212ca376c512.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
const confirmc6c195225ff0b8c75283212ca376c512Form = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirmc6c195225ff0b8c75283212ca376c512.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/api/offers/{offer}/confirm'
*/
confirmc6c195225ff0b8c75283212ca376c512Form.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirmc6c195225ff0b8c75283212ca376c512.url(args, options),
    method: 'post',
})

confirmc6c195225ff0b8c75283212ca376c512.form = confirmc6c195225ff0b8c75283212ca376c512Form
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
const confirmb02667fd9d9f2a5e5c9ca05e6baa20c8 = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.url(args, options),
    method: 'post',
})

confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.definition = {
    methods: ["post"],
    url: '/offers/{offer}/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
const confirmb02667fd9d9f2a5e5c9ca05e6baa20c8Form = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::confirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:408
* @route '/offers/{offer}/confirm'
*/
confirmb02667fd9d9f2a5e5c9ca05e6baa20c8Form.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.url(args, options),
    method: 'post',
})

confirmb02667fd9d9f2a5e5c9ca05e6baa20c8.form = confirmb02667fd9d9f2a5e5c9ca05e6baa20c8Form

export const confirm = {
    '/api/offers/{offer}/confirm': confirmc6c195225ff0b8c75283212ca376c512,
    '/offers/{offer}/confirm': confirmb02667fd9d9f2a5e5c9ca05e6baa20c8,
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
const unconfirm04f5a2270860282d233213476f439f38 = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirm04f5a2270860282d233213476f439f38.url(args, options),
    method: 'post',
})

unconfirm04f5a2270860282d233213476f439f38.definition = {
    methods: ["post"],
    url: '/api/offers/{offer}/unconfirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
unconfirm04f5a2270860282d233213476f439f38.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return unconfirm04f5a2270860282d233213476f439f38.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
unconfirm04f5a2270860282d233213476f439f38.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirm04f5a2270860282d233213476f439f38.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
const unconfirm04f5a2270860282d233213476f439f38Form = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirm04f5a2270860282d233213476f439f38.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/api/offers/{offer}/unconfirm'
*/
unconfirm04f5a2270860282d233213476f439f38Form.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirm04f5a2270860282d233213476f439f38.url(args, options),
    method: 'post',
})

unconfirm04f5a2270860282d233213476f439f38.form = unconfirm04f5a2270860282d233213476f439f38Form
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
const unconfirme945f5697892c8387f1dd8b0c6f15d71 = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirme945f5697892c8387f1dd8b0c6f15d71.url(args, options),
    method: 'post',
})

unconfirme945f5697892c8387f1dd8b0c6f15d71.definition = {
    methods: ["post"],
    url: '/offers/{offer}/unconfirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
unconfirme945f5697892c8387f1dd8b0c6f15d71.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return unconfirme945f5697892c8387f1dd8b0c6f15d71.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
unconfirme945f5697892c8387f1dd8b0c6f15d71.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unconfirme945f5697892c8387f1dd8b0c6f15d71.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
const unconfirme945f5697892c8387f1dd8b0c6f15d71Form = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirme945f5697892c8387f1dd8b0c6f15d71.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::unconfirm
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:433
* @route '/offers/{offer}/unconfirm'
*/
unconfirme945f5697892c8387f1dd8b0c6f15d71Form.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unconfirme945f5697892c8387f1dd8b0c6f15d71.url(args, options),
    method: 'post',
})

unconfirme945f5697892c8387f1dd8b0c6f15d71.form = unconfirme945f5697892c8387f1dd8b0c6f15d71Form

export const unconfirm = {
    '/api/offers/{offer}/unconfirm': unconfirm04f5a2270860282d233213476f439f38,
    '/offers/{offer}/unconfirm': unconfirme945f5697892c8387f1dd8b0c6f15d71,
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
const updateStepd096719ea04fd0f2503d4f10d5fd5372 = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStepd096719ea04fd0f2503d4f10d5fd5372.url(args, options),
    method: 'post',
})

updateStepd096719ea04fd0f2503d4f10d5fd5372.definition = {
    methods: ["post"],
    url: '/api/offers/{offer}/step',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
updateStepd096719ea04fd0f2503d4f10d5fd5372.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateStepd096719ea04fd0f2503d4f10d5fd5372.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
updateStepd096719ea04fd0f2503d4f10d5fd5372.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStepd096719ea04fd0f2503d4f10d5fd5372.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
const updateStepd096719ea04fd0f2503d4f10d5fd5372Form = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStepd096719ea04fd0f2503d4f10d5fd5372.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/api/offers/{offer}/step'
*/
updateStepd096719ea04fd0f2503d4f10d5fd5372Form.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStepd096719ea04fd0f2503d4f10d5fd5372.url(args, options),
    method: 'post',
})

updateStepd096719ea04fd0f2503d4f10d5fd5372.form = updateStepd096719ea04fd0f2503d4f10d5fd5372Form
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
const updateStep955b1e88929933eb9a173d43caa9f43a = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStep955b1e88929933eb9a173d43caa9f43a.url(args, options),
    method: 'post',
})

updateStep955b1e88929933eb9a173d43caa9f43a.definition = {
    methods: ["post"],
    url: '/offers/{offer}/step',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
updateStep955b1e88929933eb9a173d43caa9f43a.url = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateStep955b1e88929933eb9a173d43caa9f43a.definition.url
            .replace('{offer}', parsedArgs.offer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
updateStep955b1e88929933eb9a173d43caa9f43a.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStep955b1e88929933eb9a173d43caa9f43a.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
const updateStep955b1e88929933eb9a173d43caa9f43aForm = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStep955b1e88929933eb9a173d43caa9f43a.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::updateStep
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:365
* @route '/offers/{offer}/step'
*/
updateStep955b1e88929933eb9a173d43caa9f43aForm.post = (args: { offer: string | number } | [offer: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStep955b1e88929933eb9a173d43caa9f43a.url(args, options),
    method: 'post',
})

updateStep955b1e88929933eb9a173d43caa9f43a.form = updateStep955b1e88929933eb9a173d43caa9f43aForm

export const updateStep = {
    '/api/offers/{offer}/step': updateStepd096719ea04fd0f2503d4f10d5fd5372,
    '/offers/{offer}/step': updateStep955b1e88929933eb9a173d43caa9f43a,
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
const myOffers5dfc051cca1ab7acef55cf15de39a27c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myOffers5dfc051cca1ab7acef55cf15de39a27c.url(options),
    method: 'get',
})

myOffers5dfc051cca1ab7acef55cf15de39a27c.definition = {
    methods: ["get","head"],
    url: '/api/offers/my',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myOffers5dfc051cca1ab7acef55cf15de39a27c.url = (options?: RouteQueryOptions) => {
    return myOffers5dfc051cca1ab7acef55cf15de39a27c.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myOffers5dfc051cca1ab7acef55cf15de39a27c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myOffers5dfc051cca1ab7acef55cf15de39a27c.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myOffers5dfc051cca1ab7acef55cf15de39a27c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: myOffers5dfc051cca1ab7acef55cf15de39a27c.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
const myOffers5dfc051cca1ab7acef55cf15de39a27cForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers5dfc051cca1ab7acef55cf15de39a27c.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myOffers5dfc051cca1ab7acef55cf15de39a27cForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers5dfc051cca1ab7acef55cf15de39a27c.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/api/offers/my'
*/
myOffers5dfc051cca1ab7acef55cf15de39a27cForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers5dfc051cca1ab7acef55cf15de39a27c.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

myOffers5dfc051cca1ab7acef55cf15de39a27c.form = myOffers5dfc051cca1ab7acef55cf15de39a27cForm
/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
const myOffers330f62707b855d62a2f1d291a45d01c8 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myOffers330f62707b855d62a2f1d291a45d01c8.url(options),
    method: 'get',
})

myOffers330f62707b855d62a2f1d291a45d01c8.definition = {
    methods: ["get","head"],
    url: '/offers/my',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers330f62707b855d62a2f1d291a45d01c8.url = (options?: RouteQueryOptions) => {
    return myOffers330f62707b855d62a2f1d291a45d01c8.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers330f62707b855d62a2f1d291a45d01c8.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: myOffers330f62707b855d62a2f1d291a45d01c8.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers330f62707b855d62a2f1d291a45d01c8.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: myOffers330f62707b855d62a2f1d291a45d01c8.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
const myOffers330f62707b855d62a2f1d291a45d01c8Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers330f62707b855d62a2f1d291a45d01c8.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers330f62707b855d62a2f1d291a45d01c8Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers330f62707b855d62a2f1d291a45d01c8.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\OfferManagement\Controllers\OfferController::myOffers
* @see src/Presentation/OfferManagement/Controllers/OfferController.php:0
* @route '/offers/my'
*/
myOffers330f62707b855d62a2f1d291a45d01c8Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: myOffers330f62707b855d62a2f1d291a45d01c8.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

myOffers330f62707b855d62a2f1d291a45d01c8.form = myOffers330f62707b855d62a2f1d291a45d01c8Form

export const myOffers = {
    '/api/offers/my': myOffers5dfc051cca1ab7acef55cf15de39a27c,
    '/offers/my': myOffers330f62707b855d62a2f1d291a45d01c8,
}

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

const OfferController = { confirm, unconfirm, updateStep, myOffers, index, create, store, show, edit, update, send, updateSalesStage, destroy }

export default OfferController