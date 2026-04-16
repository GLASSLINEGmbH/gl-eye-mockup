import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/leads',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::index
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:36
* @route '/leads'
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

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::store
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:222
* @route '/leads'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/leads',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::store
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:222
* @route '/leads'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::store
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:222
* @route '/leads'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::store
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:222
* @route '/leads'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::store
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:222
* @route '/leads'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/leads/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
show.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::show
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:186
* @route '/leads/{id}'
*/
showForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateStatus
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:267
* @route '/leads/{id}/status'
*/
export const updateStatus = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

updateStatus.definition = {
    methods: ["patch"],
    url: '/leads/{id}/status',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateStatus
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:267
* @route '/leads/{id}/status'
*/
updateStatus.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateStatus.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateStatus
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:267
* @route '/leads/{id}/status'
*/
updateStatus.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateStatus
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:267
* @route '/leads/{id}/status'
*/
const updateStatusForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStatus.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateStatus
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:267
* @route '/leads/{id}/status'
*/
updateStatusForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateStatus.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateStatus.form = updateStatusForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updatePriority
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:282
* @route '/leads/{id}/priority'
*/
export const updatePriority = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updatePriority.url(args, options),
    method: 'patch',
})

updatePriority.definition = {
    methods: ["patch"],
    url: '/leads/{id}/priority',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updatePriority
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:282
* @route '/leads/{id}/priority'
*/
updatePriority.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updatePriority.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updatePriority
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:282
* @route '/leads/{id}/priority'
*/
updatePriority.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updatePriority.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updatePriority
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:282
* @route '/leads/{id}/priority'
*/
const updatePriorityForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updatePriority.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updatePriority
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:282
* @route '/leads/{id}/priority'
*/
updatePriorityForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updatePriority.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updatePriority.form = updatePriorityForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::assign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:297
* @route '/leads/{id}/assign'
*/
export const assign = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: assign.url(args, options),
    method: 'patch',
})

assign.definition = {
    methods: ["patch"],
    url: '/leads/{id}/assign',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::assign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:297
* @route '/leads/{id}/assign'
*/
assign.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return assign.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::assign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:297
* @route '/leads/{id}/assign'
*/
assign.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: assign.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::assign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:297
* @route '/leads/{id}/assign'
*/
const assignForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: assign.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::assign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:297
* @route '/leads/{id}/assign'
*/
assignForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: assign.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

assign.form = assignForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::addNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:337
* @route '/leads/{id}/notes'
*/
export const addNote = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addNote.url(args, options),
    method: 'post',
})

addNote.definition = {
    methods: ["post"],
    url: '/leads/{id}/notes',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::addNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:337
* @route '/leads/{id}/notes'
*/
addNote.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return addNote.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::addNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:337
* @route '/leads/{id}/notes'
*/
addNote.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: addNote.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::addNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:337
* @route '/leads/{id}/notes'
*/
const addNoteForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: addNote.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::addNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:337
* @route '/leads/{id}/notes'
*/
addNoteForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: addNote.url(args, options),
    method: 'post',
})

addNote.form = addNoteForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:352
* @route '/leads/notes/{noteId}'
*/
export const updateNote = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateNote.url(args, options),
    method: 'patch',
})

updateNote.definition = {
    methods: ["patch"],
    url: '/leads/notes/{noteId}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:352
* @route '/leads/notes/{noteId}'
*/
updateNote.url = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { noteId: args }
    }

    if (Array.isArray(args)) {
        args = {
            noteId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        noteId: args.noteId,
    }

    return updateNote.definition.url
            .replace('{noteId}', parsedArgs.noteId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:352
* @route '/leads/notes/{noteId}'
*/
updateNote.patch = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateNote.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:352
* @route '/leads/notes/{noteId}'
*/
const updateNoteForm = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateNote.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:352
* @route '/leads/notes/{noteId}'
*/
updateNoteForm.patch = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateNote.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateNote.form = updateNoteForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:368
* @route '/leads/notes/{noteId}'
*/
export const deleteNote = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteNote.url(args, options),
    method: 'delete',
})

deleteNote.definition = {
    methods: ["delete"],
    url: '/leads/notes/{noteId}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:368
* @route '/leads/notes/{noteId}'
*/
deleteNote.url = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { noteId: args }
    }

    if (Array.isArray(args)) {
        args = {
            noteId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        noteId: args.noteId,
    }

    return deleteNote.definition.url
            .replace('{noteId}', parsedArgs.noteId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:368
* @route '/leads/notes/{noteId}'
*/
deleteNote.delete = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteNote.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:368
* @route '/leads/notes/{noteId}'
*/
const deleteNoteForm = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: deleteNote.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteNote
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:368
* @route '/leads/notes/{noteId}'
*/
deleteNoteForm.delete = (args: { noteId: string | number } | [noteId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: deleteNote.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

deleteNote.form = deleteNoteForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::block
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:379
* @route '/leads/{id}/block'
*/
export const block = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: block.url(args, options),
    method: 'patch',
})

block.definition = {
    methods: ["patch"],
    url: '/leads/{id}/block',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::block
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:379
* @route '/leads/{id}/block'
*/
block.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return block.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::block
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:379
* @route '/leads/{id}/block'
*/
block.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: block.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::block
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:379
* @route '/leads/{id}/block'
*/
const blockForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: block.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::block
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:379
* @route '/leads/{id}/block'
*/
blockForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: block.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

block.form = blockForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::unblock
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:389
* @route '/leads/{id}/unblock'
*/
export const unblock = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: unblock.url(args, options),
    method: 'patch',
})

unblock.definition = {
    methods: ["patch"],
    url: '/leads/{id}/unblock',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::unblock
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:389
* @route '/leads/{id}/unblock'
*/
unblock.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return unblock.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::unblock
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:389
* @route '/leads/{id}/unblock'
*/
unblock.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: unblock.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::unblock
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:389
* @route '/leads/{id}/unblock'
*/
const unblockForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unblock.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::unblock
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:389
* @route '/leads/{id}/unblock'
*/
unblockForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: unblock.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

unblock.form = unblockForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateInteraction
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:399
* @route '/leads/{id}/interaction'
*/
export const updateInteraction = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateInteraction.url(args, options),
    method: 'patch',
})

updateInteraction.definition = {
    methods: ["patch"],
    url: '/leads/{id}/interaction',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateInteraction
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:399
* @route '/leads/{id}/interaction'
*/
updateInteraction.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateInteraction.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateInteraction
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:399
* @route '/leads/{id}/interaction'
*/
updateInteraction.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateInteraction.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateInteraction
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:399
* @route '/leads/{id}/interaction'
*/
const updateInteractionForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateInteraction.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateInteraction
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:399
* @route '/leads/{id}/interaction'
*/
updateInteractionForm.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateInteraction.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateInteraction.form = updateInteractionForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:411
* @route '/leads/{id}/reminders'
*/
export const storeReminder = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeReminder.url(args, options),
    method: 'post',
})

storeReminder.definition = {
    methods: ["post"],
    url: '/leads/{id}/reminders',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:411
* @route '/leads/{id}/reminders'
*/
storeReminder.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return storeReminder.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:411
* @route '/leads/{id}/reminders'
*/
storeReminder.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeReminder.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:411
* @route '/leads/{id}/reminders'
*/
const storeReminderForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storeReminder.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:411
* @route '/leads/{id}/reminders'
*/
storeReminderForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storeReminder.url(args, options),
    method: 'post',
})

storeReminder.form = storeReminderForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:433
* @route '/leads/reminders/{reminderId}'
*/
export const updateReminder = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateReminder.url(args, options),
    method: 'patch',
})

updateReminder.definition = {
    methods: ["patch"],
    url: '/leads/reminders/{reminderId}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:433
* @route '/leads/reminders/{reminderId}'
*/
updateReminder.url = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { reminderId: args }
    }

    if (Array.isArray(args)) {
        args = {
            reminderId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        reminderId: args.reminderId,
    }

    return updateReminder.definition.url
            .replace('{reminderId}', parsedArgs.reminderId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:433
* @route '/leads/reminders/{reminderId}'
*/
updateReminder.patch = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateReminder.url(args, options),
    method: 'patch',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:433
* @route '/leads/reminders/{reminderId}'
*/
const updateReminderForm = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateReminder.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::updateReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:433
* @route '/leads/reminders/{reminderId}'
*/
updateReminderForm.patch = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: updateReminder.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

updateReminder.form = updateReminderForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:457
* @route '/leads/reminders/{reminderId}'
*/
export const deleteReminder = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteReminder.url(args, options),
    method: 'delete',
})

deleteReminder.definition = {
    methods: ["delete"],
    url: '/leads/reminders/{reminderId}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:457
* @route '/leads/reminders/{reminderId}'
*/
deleteReminder.url = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { reminderId: args }
    }

    if (Array.isArray(args)) {
        args = {
            reminderId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        reminderId: args.reminderId,
    }

    return deleteReminder.definition.url
            .replace('{reminderId}', parsedArgs.reminderId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:457
* @route '/leads/reminders/{reminderId}'
*/
deleteReminder.delete = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteReminder.url(args, options),
    method: 'delete',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:457
* @route '/leads/reminders/{reminderId}'
*/
const deleteReminderForm = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: deleteReminder.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::deleteReminder
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:457
* @route '/leads/reminders/{reminderId}'
*/
deleteReminderForm.delete = (args: { reminderId: string | number } | [reminderId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: deleteReminder.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

deleteReminder.form = deleteReminderForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeFile
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:468
* @route '/leads/{id}/files'
*/
export const storeFile = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeFile.url(args, options),
    method: 'post',
})

storeFile.definition = {
    methods: ["post"],
    url: '/leads/{id}/files',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeFile
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:468
* @route '/leads/{id}/files'
*/
storeFile.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return storeFile.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeFile
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:468
* @route '/leads/{id}/files'
*/
storeFile.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeFile.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeFile
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:468
* @route '/leads/{id}/files'
*/
const storeFileForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storeFile.url(args, options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::storeFile
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:468
* @route '/leads/{id}/files'
*/
storeFileForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: storeFile.url(args, options),
    method: 'post',
})

storeFile.form = storeFileForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
export const diagnose = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: diagnose.url(options),
    method: 'get',
})

diagnose.definition = {
    methods: ["get","head"],
    url: '/leads/diagnose',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
diagnose.url = (options?: RouteQueryOptions) => {
    return diagnose.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
diagnose.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: diagnose.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
diagnose.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: diagnose.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
const diagnoseForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: diagnose.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
diagnoseForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: diagnose.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::diagnose
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:128
* @route '/leads/diagnose'
*/
diagnoseForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: diagnose.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

diagnose.form = diagnoseForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::autoAssign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:142
* @route '/leads/auto-assign'
*/
export const autoAssign = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: autoAssign.url(options),
    method: 'post',
})

autoAssign.definition = {
    methods: ["post"],
    url: '/leads/auto-assign',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::autoAssign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:142
* @route '/leads/auto-assign'
*/
autoAssign.url = (options?: RouteQueryOptions) => {
    return autoAssign.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::autoAssign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:142
* @route '/leads/auto-assign'
*/
autoAssign.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: autoAssign.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::autoAssign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:142
* @route '/leads/auto-assign'
*/
const autoAssignForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: autoAssign.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::autoAssign
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:142
* @route '/leads/auto-assign'
*/
autoAssignForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: autoAssign.url(options),
    method: 'post',
})

autoAssign.form = autoAssignForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::archiveZombies
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:658
* @route '/leads/archive-zombies'
*/
export const archiveZombies = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archiveZombies.url(options),
    method: 'post',
})

archiveZombies.definition = {
    methods: ["post"],
    url: '/leads/archive-zombies',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::archiveZombies
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:658
* @route '/leads/archive-zombies'
*/
archiveZombies.url = (options?: RouteQueryOptions) => {
    return archiveZombies.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::archiveZombies
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:658
* @route '/leads/archive-zombies'
*/
archiveZombies.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: archiveZombies.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::archiveZombies
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:658
* @route '/leads/archive-zombies'
*/
const archiveZombiesForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: archiveZombies.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::archiveZombies
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:658
* @route '/leads/archive-zombies'
*/
archiveZombiesForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: archiveZombies.url(options),
    method: 'post',
})

archiveZombies.form = archiveZombiesForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::retryGeocoding
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:668
* @route '/leads/retry-geocoding'
*/
export const retryGeocoding = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retryGeocoding.url(options),
    method: 'post',
})

retryGeocoding.definition = {
    methods: ["post"],
    url: '/leads/retry-geocoding',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::retryGeocoding
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:668
* @route '/leads/retry-geocoding'
*/
retryGeocoding.url = (options?: RouteQueryOptions) => {
    return retryGeocoding.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::retryGeocoding
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:668
* @route '/leads/retry-geocoding'
*/
retryGeocoding.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: retryGeocoding.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::retryGeocoding
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:668
* @route '/leads/retry-geocoding'
*/
const retryGeocodingForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retryGeocoding.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::retryGeocoding
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:668
* @route '/leads/retry-geocoding'
*/
retryGeocodingForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: retryGeocoding.url(options),
    method: 'post',
})

retryGeocoding.form = retryGeocodingForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::cleanAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:678
* @route '/leads/clean-assignments'
*/
export const cleanAssignments = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cleanAssignments.url(options),
    method: 'post',
})

cleanAssignments.definition = {
    methods: ["post"],
    url: '/leads/clean-assignments',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::cleanAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:678
* @route '/leads/clean-assignments'
*/
cleanAssignments.url = (options?: RouteQueryOptions) => {
    return cleanAssignments.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::cleanAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:678
* @route '/leads/clean-assignments'
*/
cleanAssignments.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cleanAssignments.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::cleanAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:678
* @route '/leads/clean-assignments'
*/
const cleanAssignmentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cleanAssignments.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::cleanAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:678
* @route '/leads/clean-assignments'
*/
cleanAssignmentsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: cleanAssignments.url(options),
    method: 'post',
})

cleanAssignments.form = cleanAssignmentsForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixMissingStats
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:687
* @route '/leads/fix-missing-stats'
*/
export const fixMissingStats = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: fixMissingStats.url(options),
    method: 'post',
})

fixMissingStats.definition = {
    methods: ["post"],
    url: '/leads/fix-missing-stats',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixMissingStats
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:687
* @route '/leads/fix-missing-stats'
*/
fixMissingStats.url = (options?: RouteQueryOptions) => {
    return fixMissingStats.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixMissingStats
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:687
* @route '/leads/fix-missing-stats'
*/
fixMissingStats.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: fixMissingStats.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixMissingStats
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:687
* @route '/leads/fix-missing-stats'
*/
const fixMissingStatsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: fixMissingStats.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixMissingStats
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:687
* @route '/leads/fix-missing-stats'
*/
fixMissingStatsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: fixMissingStats.url(options),
    method: 'post',
})

fixMissingStats.form = fixMissingStatsForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixWrongAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:164
* @route '/leads/fix-wrong-assignments'
*/
export const fixWrongAssignments = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: fixWrongAssignments.url(options),
    method: 'post',
})

fixWrongAssignments.definition = {
    methods: ["post"],
    url: '/leads/fix-wrong-assignments',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixWrongAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:164
* @route '/leads/fix-wrong-assignments'
*/
fixWrongAssignments.url = (options?: RouteQueryOptions) => {
    return fixWrongAssignments.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixWrongAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:164
* @route '/leads/fix-wrong-assignments'
*/
fixWrongAssignments.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: fixWrongAssignments.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixWrongAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:164
* @route '/leads/fix-wrong-assignments'
*/
const fixWrongAssignmentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: fixWrongAssignments.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::fixWrongAssignments
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:164
* @route '/leads/fix-wrong-assignments'
*/
fixWrongAssignmentsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: fixWrongAssignments.url(options),
    method: 'post',
})

fixWrongAssignments.form = fixWrongAssignmentsForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::importSalesViewer
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:488
* @route '/leads/import/salesviewer'
*/
export const importSalesViewer = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importSalesViewer.url(options),
    method: 'post',
})

importSalesViewer.definition = {
    methods: ["post"],
    url: '/leads/import/salesviewer',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::importSalesViewer
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:488
* @route '/leads/import/salesviewer'
*/
importSalesViewer.url = (options?: RouteQueryOptions) => {
    return importSalesViewer.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::importSalesViewer
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:488
* @route '/leads/import/salesviewer'
*/
importSalesViewer.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importSalesViewer.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::importSalesViewer
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:488
* @route '/leads/import/salesviewer'
*/
const importSalesViewerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: importSalesViewer.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::importSalesViewer
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:488
* @route '/leads/import/salesviewer'
*/
importSalesViewerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: importSalesViewer.url(options),
    method: 'post',
})

importSalesViewer.form = importSalesViewerForm

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::matchCustomers
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:254
* @route '/leads/match-customers'
*/
export const matchCustomers = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: matchCustomers.url(options),
    method: 'post',
})

matchCustomers.definition = {
    methods: ["post"],
    url: '/leads/match-customers',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::matchCustomers
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:254
* @route '/leads/match-customers'
*/
matchCustomers.url = (options?: RouteQueryOptions) => {
    return matchCustomers.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::matchCustomers
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:254
* @route '/leads/match-customers'
*/
matchCustomers.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: matchCustomers.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::matchCustomers
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:254
* @route '/leads/match-customers'
*/
const matchCustomersForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: matchCustomers.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\LeadsManagement\Controllers\LeadsController::matchCustomers
* @see src/Presentation/LeadsManagement/Controllers/LeadsController.php:254
* @route '/leads/match-customers'
*/
matchCustomersForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: matchCustomers.url(options),
    method: 'post',
})

matchCustomers.form = matchCustomersForm

const leads = {
    index: Object.assign(index, index),
    search: Object.assign(search, search),
    store: Object.assign(store, store),
    show: Object.assign(show, show),
    updateStatus: Object.assign(updateStatus, updateStatus),
    updatePriority: Object.assign(updatePriority, updatePriority),
    assign: Object.assign(assign, assign),
    addNote: Object.assign(addNote, addNote),
    updateNote: Object.assign(updateNote, updateNote),
    deleteNote: Object.assign(deleteNote, deleteNote),
    block: Object.assign(block, block),
    unblock: Object.assign(unblock, unblock),
    updateInteraction: Object.assign(updateInteraction, updateInteraction),
    storeReminder: Object.assign(storeReminder, storeReminder),
    updateReminder: Object.assign(updateReminder, updateReminder),
    deleteReminder: Object.assign(deleteReminder, deleteReminder),
    storeFile: Object.assign(storeFile, storeFile),
    diagnose: Object.assign(diagnose, diagnose),
    autoAssign: Object.assign(autoAssign, autoAssign),
    archiveZombies: Object.assign(archiveZombies, archiveZombies),
    retryGeocoding: Object.assign(retryGeocoding, retryGeocoding),
    cleanAssignments: Object.assign(cleanAssignments, cleanAssignments),
    fixMissingStats: Object.assign(fixMissingStats, fixMissingStats),
    fixWrongAssignments: Object.assign(fixWrongAssignments, fixWrongAssignments),
    importSalesViewer: Object.assign(importSalesViewer, importSalesViewer),
    matchCustomers: Object.assign(matchCustomers, matchCustomers),
}

export default leads