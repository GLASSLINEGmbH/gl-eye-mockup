/**
 * Flash message handler composable
 *
 * Automatically displays toast notifications from Laravel flash messages
 * sent via Inertia redirects.
 *
 * @example Backend usage:
 * ```php
 * return redirect()->route('users.index')
 *     ->with('success', 'User created successfully!');
 *
 * return redirect()->back()
 *     ->with('error', 'Failed to update user.');
 * ```
 *
 * @example Frontend usage (in layout):
 * ```vue
 * <script setup>
 * import { useFlashMessages } from '@/shared/composables/useFlashMessages'
 *
 * // Initialize flash message handling
 * useFlashMessages()
 * </script>
 * ```
 */

import { usePage } from '@inertiajs/vue3'
import { watch } from 'vue'
import { useToast } from './useToast'
import type { FlashMessage } from '@/types/toast'

export function useFlashMessages() {
    const page = usePage()
    const toast = useToast()

    // Watch for flash messages in Inertia page props
    watch(
        () => page.props.flash as FlashMessage | undefined,
        (flash) => {
            if (!flash) return

            // Display success message
            if (flash.success) {
                toast.success(flash.success)
            }

            // Display error message
            if (flash.error) {
                toast.error(flash.error)
            }

            // Display warning message
            if (flash.warning) {
                toast.warning(flash.warning)
            }

            // Display info message
            if (flash.info) {
                toast.info(flash.info)
            }

            // Display generic message
            if (flash.message) {
                toast.message(flash.message)
            }
        },
    )
}

