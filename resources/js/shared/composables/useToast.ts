/**
 * Toast notification composable
 * 
 * Provides programmatic API for displaying toast notifications throughout the app.
 * Built on top of vue-sonner via shadcn-vue's Sonner component.
 * 
 * @example
 * ```ts
 * const toast = useToast()
 * 
 * // Simple messages
 * toast.success('User created successfully!')
 * toast.error('Failed to save changes')
 * 
 * // With options
 * toast.success('Profile updated', {
 *   description: 'Your changes have been saved',
 *   action: {
 *     label: 'View',
 *     onClick: () => router.visit('/profile')
 *   }
 * })
 * 
 * // Promise-based (for async operations)
 * toast.promise(
 *   fetchData(),
 *   {
 *     loading: 'Saving...',
 *     success: 'Saved successfully!',
 *     error: 'Failed to save'
 *   }
 * )
 * ```
 */

import { toast as sonnerToast } from 'vue-sonner'
import type { ToastOptions, PromiseToastOptions } from '@/types/toast'

// Default duration in milliseconds
const DEFAULT_DURATION = 4000

/**
 * Convert our ToastOptions to vue-sonner's expected format
 */
function convertOptions(options?: ToastOptions) {
    if (!options) return { duration: DEFAULT_DURATION }

    return {
        description: options.description,
        duration: options.duration ?? DEFAULT_DURATION,
        id: options.id,
        action: options.action
            ? {
                label: options.action.label,
                onClick: options.action.onClick,
            }
            : undefined,
        cancel: options.cancel
            ? {
                label: options.cancel.label,
                onClick: options.cancel.onClick,
            }
            : undefined,
    }
}

export function useToast() {
    return {
        /**
         * Display a success toast
         */
        success(message: string, options?: ToastOptions) {
            return sonnerToast.success(message, convertOptions(options))
        },

        /**
         * Display an error toast
         */
        error(message: string, options?: ToastOptions) {
            return sonnerToast.error(message, convertOptions(options))
        },

        /**
         * Display a warning toast
         */
        warning(message: string, options?: ToastOptions) {
            return sonnerToast.warning(message, convertOptions(options))
        },

        /**
         * Display an info toast
         */
        info(message: string, options?: ToastOptions) {
            return sonnerToast.info(message, convertOptions(options))
        },

        /**
         * Display a generic message toast
         */
        message(message: string, options?: ToastOptions) {
            return sonnerToast.message(message, convertOptions(options))
        },

        /**
         * Display a promise-based toast for async operations
         * 
         * @example
         * ```ts
         * toast.promise(
         *   saveUser(userData),
         *   {
         *     loading: 'Saving user...',
         *     success: 'User saved successfully!',
         *     error: 'Failed to save user'
         *   }
         * )
         * ```
         */
        promise<T>(
            promise: Promise<T> | (() => Promise<T>),
            options: PromiseToastOptions<T>,
        ) {
            return sonnerToast.promise(promise, {
                loading: options.loading,
                success: options.success,
                error: options.error,
                description: options.description,
                duration: options.duration ?? DEFAULT_DURATION,
            })
        },

        /**
         * Display a custom toast (for advanced use cases)
         */
        custom(message: string, options?: ToastOptions) {
            return sonnerToast(message, convertOptions(options))
        },

        /**
         * Dismiss a specific toast by ID
         */
        dismiss(id?: string | number) {
            return sonnerToast.dismiss(id)
        },

        /**
         * Dismiss all toasts
         */
        dismissAll() {
            return sonnerToast.dismiss()
        },
    }
}

