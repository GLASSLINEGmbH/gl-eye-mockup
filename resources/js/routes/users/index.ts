import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/users',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::index
* @see src/Presentation/UsersManagement/Controllers/UserController.php:50
* @route '/users'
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
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
export const invite = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: invite.url(options),
    method: 'get',
})

invite.definition = {
    methods: ["get","head"],
    url: '/users/invite',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
invite.url = (options?: RouteQueryOptions) => {
    return invite.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
invite.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: invite.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
invite.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: invite.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
const inviteForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: invite.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
inviteForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: invite.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::invite
* @see src/Presentation/UsersManagement/Controllers/UserController.php:114
* @route '/users/invite'
*/
inviteForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: invite.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

invite.form = inviteForm

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::store
* @see src/Presentation/UsersManagement/Controllers/UserController.php:125
* @route '/users'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/users',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::store
* @see src/Presentation/UsersManagement/Controllers/UserController.php:125
* @route '/users'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::store
* @see src/Presentation/UsersManagement/Controllers/UserController.php:125
* @route '/users'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::store
* @see src/Presentation/UsersManagement/Controllers/UserController.php:125
* @route '/users'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::store
* @see src/Presentation/UsersManagement/Controllers/UserController.php:125
* @route '/users'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
export const show = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/users/{user}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
show.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        user: typeof args.user === 'object'
        ? args.user.id
        : args.user,
    }

    return show.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
show.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
show.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
const showForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
showForm.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::show
* @see src/Presentation/UsersManagement/Controllers/UserController.php:81
* @route '/users/{user}'
*/
showForm.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\UsersManagement\Controllers\UserController::update
* @see src/Presentation/UsersManagement/Controllers/UserController.php:153
* @route '/users/{user}'
*/
export const update = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/users/{user}',
} satisfies RouteDefinition<["put"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::update
* @see src/Presentation/UsersManagement/Controllers/UserController.php:153
* @route '/users/{user}'
*/
update.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        user: typeof args.user === 'object'
        ? args.user.id
        : args.user,
    }

    return update.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::update
* @see src/Presentation/UsersManagement/Controllers/UserController.php:153
* @route '/users/{user}'
*/
update.put = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::update
* @see src/Presentation/UsersManagement/Controllers/UserController.php:153
* @route '/users/{user}'
*/
const updateForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::update
* @see src/Presentation/UsersManagement/Controllers/UserController.php:153
* @route '/users/{user}'
*/
updateForm.put = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \Src\Presentation\UsersManagement\Controllers\UserController::destroy
* @see src/Presentation/UsersManagement/Controllers/UserController.php:206
* @route '/users/{user}'
*/
export const destroy = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/users/{user}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::destroy
* @see src/Presentation/UsersManagement/Controllers/UserController.php:206
* @route '/users/{user}'
*/
destroy.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        user: typeof args.user === 'object'
        ? args.user.id
        : args.user,
    }

    return destroy.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::destroy
* @see src/Presentation/UsersManagement/Controllers/UserController.php:206
* @route '/users/{user}'
*/
destroy.delete = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::destroy
* @see src/Presentation/UsersManagement/Controllers/UserController.php:206
* @route '/users/{user}'
*/
const destroyForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::destroy
* @see src/Presentation/UsersManagement/Controllers/UserController.php:206
* @route '/users/{user}'
*/
destroyForm.delete = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::deactivate
* @see src/Presentation/UsersManagement/Controllers/UserController.php:180
* @route '/users/{user}/deactivate'
*/
export const deactivate = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: deactivate.url(args, options),
    method: 'post',
})

deactivate.definition = {
    methods: ["post"],
    url: '/users/{user}/deactivate',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::deactivate
* @see src/Presentation/UsersManagement/Controllers/UserController.php:180
* @route '/users/{user}/deactivate'
*/
deactivate.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        user: typeof args.user === 'object'
        ? args.user.id
        : args.user,
    }

    return deactivate.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::deactivate
* @see src/Presentation/UsersManagement/Controllers/UserController.php:180
* @route '/users/{user}/deactivate'
*/
deactivate.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: deactivate.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::deactivate
* @see src/Presentation/UsersManagement/Controllers/UserController.php:180
* @route '/users/{user}/deactivate'
*/
const deactivateForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: deactivate.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::deactivate
* @see src/Presentation/UsersManagement/Controllers/UserController.php:180
* @route '/users/{user}/deactivate'
*/
deactivateForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: deactivate.url(args, options),
    method: 'post',
})

deactivate.form = deactivateForm

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::restore
* @see src/Presentation/UsersManagement/Controllers/UserController.php:193
* @route '/users/{user}/restore'
*/
export const restore = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restore.url(args, options),
    method: 'post',
})

restore.definition = {
    methods: ["post"],
    url: '/users/{user}/restore',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::restore
* @see src/Presentation/UsersManagement/Controllers/UserController.php:193
* @route '/users/{user}/restore'
*/
restore.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        user: typeof args.user === 'object'
        ? args.user.id
        : args.user,
    }

    return restore.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::restore
* @see src/Presentation/UsersManagement/Controllers/UserController.php:193
* @route '/users/{user}/restore'
*/
restore.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restore.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::restore
* @see src/Presentation/UsersManagement/Controllers/UserController.php:193
* @route '/users/{user}/restore'
*/
const restoreForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: restore.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::restore
* @see src/Presentation/UsersManagement/Controllers/UserController.php:193
* @route '/users/{user}/restore'
*/
restoreForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: restore.url(args, options),
    method: 'post',
})

restore.form = restoreForm

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::sendPasswordReset
* @see src/Presentation/UsersManagement/Controllers/UserController.php:276
* @route '/users/{user}/password-reset'
*/
export const sendPasswordReset = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendPasswordReset.url(args, options),
    method: 'post',
})

sendPasswordReset.definition = {
    methods: ["post"],
    url: '/users/{user}/password-reset',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::sendPasswordReset
* @see src/Presentation/UsersManagement/Controllers/UserController.php:276
* @route '/users/{user}/password-reset'
*/
sendPasswordReset.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        user: typeof args.user === 'object'
        ? args.user.id
        : args.user,
    }

    return sendPasswordReset.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::sendPasswordReset
* @see src/Presentation/UsersManagement/Controllers/UserController.php:276
* @route '/users/{user}/password-reset'
*/
sendPasswordReset.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sendPasswordReset.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::sendPasswordReset
* @see src/Presentation/UsersManagement/Controllers/UserController.php:276
* @route '/users/{user}/password-reset'
*/
const sendPasswordResetForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: sendPasswordReset.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\UsersManagement\Controllers\UserController::sendPasswordReset
* @see src/Presentation/UsersManagement/Controllers/UserController.php:276
* @route '/users/{user}/password-reset'
*/
sendPasswordResetForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: sendPasswordReset.url(args, options),
    method: 'post',
})

sendPasswordReset.form = sendPasswordResetForm

const users = {
    index: Object.assign(index, index),
    invite: Object.assign(invite, invite),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
    deactivate: Object.assign(deactivate, deactivate),
    restore: Object.assign(restore, restore),
    sendPasswordReset: Object.assign(sendPasswordReset, sendPasswordReset),
}

export default users