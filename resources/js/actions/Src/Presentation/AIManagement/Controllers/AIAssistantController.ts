import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/ai-assistant',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::index
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:32
* @route '/ai-assistant'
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
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
export const threads = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: threads.url(options),
    method: 'get',
})

threads.definition = {
    methods: ["get","head"],
    url: '/ai-assistant/threads',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
threads.url = (options?: RouteQueryOptions) => {
    return threads.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
threads.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: threads.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
threads.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: threads.url(options),
    method: 'head',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
const threadsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: threads.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
threadsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: threads.url(options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::threads
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:49
* @route '/ai-assistant/threads'
*/
threadsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: threads.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

threads.form = threadsForm

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
export const showThread = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showThread.url(args, options),
    method: 'get',
})

showThread.definition = {
    methods: ["get","head"],
    url: '/ai-assistant/threads/{threadId}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showThread.url = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showThread.definition.url
            .replace('{threadId}', parsedArgs.threadId.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showThread.get = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showThread.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showThread.head = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showThread.url(args, options),
    method: 'head',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
const showThreadForm = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showThread.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showThreadForm.get = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showThread.url(args, options),
    method: 'get',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::showThread
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:58
* @route '/ai-assistant/threads/{threadId}'
*/
showThreadForm.head = (args: { threadId: string | number } | [threadId: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: showThread.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

showThread.form = showThreadForm

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::overview
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:65
* @route '/ai-assistant/overview'
*/
export const overview = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: overview.url(options),
    method: 'post',
})

overview.definition = {
    methods: ["post"],
    url: '/ai-assistant/overview',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::overview
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:65
* @route '/ai-assistant/overview'
*/
overview.url = (options?: RouteQueryOptions) => {
    return overview.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::overview
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:65
* @route '/ai-assistant/overview'
*/
overview.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: overview.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::overview
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:65
* @route '/ai-assistant/overview'
*/
const overviewForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: overview.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::overview
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:65
* @route '/ai-assistant/overview'
*/
overviewForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: overview.url(options),
    method: 'post',
})

overview.form = overviewForm

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::chat
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:151
* @route '/ai-assistant/chat'
*/
export const chat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: chat.url(options),
    method: 'post',
})

chat.definition = {
    methods: ["post"],
    url: '/ai-assistant/chat',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::chat
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:151
* @route '/ai-assistant/chat'
*/
chat.url = (options?: RouteQueryOptions) => {
    return chat.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::chat
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:151
* @route '/ai-assistant/chat'
*/
chat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: chat.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::chat
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:151
* @route '/ai-assistant/chat'
*/
const chatForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: chat.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::chat
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:151
* @route '/ai-assistant/chat'
*/
chatForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: chat.url(options),
    method: 'post',
})

chat.form = chatForm

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::report
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:537
* @route '/ai-assistant/report'
*/
export const report = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: report.url(options),
    method: 'post',
})

report.definition = {
    methods: ["post"],
    url: '/ai-assistant/report',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::report
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:537
* @route '/ai-assistant/report'
*/
report.url = (options?: RouteQueryOptions) => {
    return report.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::report
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:537
* @route '/ai-assistant/report'
*/
report.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: report.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::report
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:537
* @route '/ai-assistant/report'
*/
const reportForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: report.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::report
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:537
* @route '/ai-assistant/report'
*/
reportForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: report.url(options),
    method: 'post',
})

report.form = reportForm

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::transcribe
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:508
* @route '/ai-assistant/transcribe'
*/
export const transcribe = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: transcribe.url(options),
    method: 'post',
})

transcribe.definition = {
    methods: ["post"],
    url: '/ai-assistant/transcribe',
} satisfies RouteDefinition<["post"]>

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::transcribe
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:508
* @route '/ai-assistant/transcribe'
*/
transcribe.url = (options?: RouteQueryOptions) => {
    return transcribe.definition.url + queryParams(options)
}

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::transcribe
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:508
* @route '/ai-assistant/transcribe'
*/
transcribe.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: transcribe.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::transcribe
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:508
* @route '/ai-assistant/transcribe'
*/
const transcribeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: transcribe.url(options),
    method: 'post',
})

/**
* @see \Src\Presentation\AIManagement\Controllers\AIAssistantController::transcribe
* @see src/Presentation/AIManagement/Controllers/AIAssistantController.php:508
* @route '/ai-assistant/transcribe'
*/
transcribeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: transcribe.url(options),
    method: 'post',
})

transcribe.form = transcribeForm

const AIAssistantController = { index, threads, showThread, overview, chat, report, transcribe }

export default AIAssistantController