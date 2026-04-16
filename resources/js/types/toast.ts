/**
 * Toast notification type definitions
 */

export interface ToastAction {
    label: string
    onClick: () => void
}

export interface ToastOptions {
    description?: string
    duration?: number
    action?: ToastAction
    cancel?: ToastAction
    id?: string | number
}

export interface PromiseToastOptions<T = unknown> {
    loading: string
    success: string | ((data: T) => string)
    error: string | ((error: Error) => string)
    description?: string
    duration?: number
}

export interface FlashMessage {
    success?: string
    error?: string
    warning?: string
    info?: string
    message?: string
}

