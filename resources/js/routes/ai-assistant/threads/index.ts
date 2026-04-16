import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
export const show = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/ai-assistant/threads/{threadId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
show.url = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { threadId: args }
    }

    if (Array.isArray(args)) {
        args = {
            threadId: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        threadId: args.threadId,
    }

    return show.definition.url
            .replace('{threadId}', parsedArgs.threadId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
show.get = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
show.head = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
const showForm = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showForm.get = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::show
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showForm.head = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

show.form = showForm

const threads = {
    show: Object.assign(show, show),
}

export default threads