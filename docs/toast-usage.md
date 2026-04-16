# Toast Notification System - Usage Guide

This document explains how to use the toast notification system in catalog-remake.

## Overview

The toast system provides consistent user feedback throughout the application using **shadcn-vue's Sonner component**. It supports both programmatic usage from Vue components and automatic display of Laravel flash messages.

## Quick Start

### From Vue Components (Frontend)

```vue
<script setup lang="ts">
import { useToast } from '@/composables/useToast'

const toast = useToast()

// Simple messages
const handleSuccess = () => {
  toast.success('User created successfully!')
}

const handleError = () => {
  toast.error('Failed to save changes')
}

const handleWarning = () => {
  toast.warning('Session expires in 5 minutes')
}

const handleInfo = () => {
  toast.info('New features available')
}
</script>
```

### From Laravel Controllers (Backend)

```php
// Success message
return redirect()->route('users.index')
    ->with('success', 'User created successfully!');

// Error message
return redirect()->back()
    ->with('error', 'Failed to update user.');

// Warning message
return redirect()->back()
    ->with('warning', 'Some data was skipped.');

// Info message
return redirect()->route('dashboard')
    ->with('info', 'Your trial expires in 7 days.');

// Generic message
return redirect()->back()
    ->with('message', 'Operation completed.');
```

## Advanced Usage

### With Action Buttons

```vue
<script setup lang="ts">
import { useToast } from '@/composables/useToast'
import { router } from '@inertiajs/vue3'

const toast = useToast()

const deleteUser = () => {
  // Perform deletion...
  
  toast.success('User deleted', {
    description: 'The user has been removed',
    action: {
      label: 'Undo',
      onClick: () => {
        // Restore user logic
        console.log('Restoring user...')
      }
    }
  })
}

const saveProfile = () => {
  toast.success('Profile updated', {
    description: 'Your changes have been saved',
    action: {
      label: 'View',
      onClick: () => router.visit('/profile')
    }
  })
}
</script>
```

### Promise-Based Toasts (Async Operations)

Perfect for showing loading state and handling success/error automatically:

```vue
<script setup lang="ts">
import { useToast } from '@/composables/useToast'

const toast = useToast()

const saveData = async () => {
  const promise = fetch('/api/users', {
    method: 'POST',
    body: JSON.stringify({ name: 'John' })
  })

  toast.promise(promise, {
    loading: 'Saving user...',
    success: 'User saved successfully!',
    error: 'Failed to save user'
  })
}

// With dynamic messages
const updateUser = async (userId: number) => {
  const promise = fetch(`/api/users/${userId}`, {
    method: 'PUT',
    body: JSON.stringify({ name: 'Jane' })
  })

  toast.promise(promise, {
    loading: 'Updating user...',
    success: (data) => `User ${data.name} updated!`,
    error: (err) => `Failed: ${err.message}`
  })
}
</script>
```

### Custom Duration

```ts
// Show for 10 seconds
toast.success('Important message', {
  duration: 10000
})

// Show for 2 seconds
toast.info('Quick tip', {
  duration: 2000
})
```

### With Description

```ts
toast.success('Email sent', {
  description: 'Your message was delivered to john@example.com',
  duration: 5000
})

toast.error('Upload failed', {
  description: 'File size must be less than 10MB'
})
```

### Dismissing Toasts

```ts
const toast = useToast()

// Dismiss specific toast
const toastId = toast.success('Processing...')
setTimeout(() => {
  toast.dismiss(toastId)
}, 3000)

// Dismiss all toasts
toast.dismissAll()
```

## API Reference

### useToast()

Returns an object with the following methods:

#### `success(message: string, options?: ToastOptions)`
Display a success toast with green styling.

#### `error(message: string, options?: ToastOptions)`
Display an error toast with red styling.

#### `warning(message: string, options?: ToastOptions)`
Display a warning toast with yellow/orange styling.

#### `info(message: string, options?: ToastOptions)`
Display an info toast with blue styling.

#### `message(message: string, options?: ToastOptions)`
Display a generic message toast.

#### `promise<T>(promise: Promise<T>, options: PromiseToastOptions<T>)`
Display a promise-based toast that shows loading, success, and error states automatically.

#### `custom(message: string, options?: ToastOptions)`
Display a custom toast (for advanced use cases).

#### `dismiss(id?: string | number)`
Dismiss a specific toast by ID.

#### `dismissAll()`
Dismiss all active toasts.

### ToastOptions

```typescript
interface ToastOptions {
  description?: string        // Additional description text
  duration?: number           // Duration in milliseconds (default: 4000)
  id?: string | number        // Custom ID for the toast
  action?: ToastAction        // Action button configuration
  cancel?: ToastAction        // Cancel button configuration
}

interface ToastAction {
  label: string               // Button text
  onClick: () => void         // Click handler
}
```

### PromiseToastOptions

```typescript
interface PromiseToastOptions<T = unknown> {
  loading: string                          // Message during loading
  success: string | ((data: T) => string)  // Success message
  error: string | ((error: Error) => string) // Error message
  description?: string                     // Additional description
  duration?: number                        // Duration in milliseconds
}
```

## Backend Flash Message Types

The following flash message types are automatically handled:

| Flash Key | Toast Type | Example |
|-----------|------------|---------|
| `success` | Success (green) | `->with('success', 'User created!')` |
| `error` | Error (red) | `->with('error', 'Failed to save')` |
| `warning` | Warning (orange) | `->with('warning', 'Data incomplete')` |
| `info` | Info (blue) | `->with('info', 'Trial ending soon')` |
| `message` | Generic | `->with('message', 'Process done')` |

## Best Practices

### ✅ Do

- Use **success** for completed actions (created, updated, deleted)
- Use **error** for failures and validation errors
- Use **warning** for non-critical issues or cautionary messages
- Use **info** for helpful information or tips
- Use **promise** toasts for async operations (loading states)
- Keep messages concise and actionable
- Use descriptions for additional context when needed
- Prefer flash messages from backend for redirects

### ❌ Don't

- Don't use toasts for critical errors (use modals instead)
- Don't show too many toasts at once (they auto-stack, but avoid spam)
- Don't use extremely long messages (use descriptions or modals)
- Don't use toasts for complex forms or multi-step processes
- Don't forget to handle error cases in promise toasts

## Styling & Theming

The toast system automatically supports:
- ✅ Light and dark mode
- ✅ Responsive sizing
- ✅ Custom positioning (bottom-right by default)
- ✅ Rich colors (`richColors` prop enabled)
- ✅ Stacking animations
- ✅ Tailwind CSS integration

Colors are based on your Tailwind theme and CSS variables.

## Accessibility

Sonner includes built-in accessibility features:
- ARIA live regions for screen reader announcements
- Keyboard navigation (Esc to close)
- Focus management
- Semantic HTML structure

## Examples

### User CRUD Operations

```php
// Create
return redirect()->route('users.index')
    ->with('success', 'User created successfully!');

// Update
return redirect()->route('users.show', $user)
    ->with('success', 'User profile updated.');

// Delete
return redirect()->route('users.index')
    ->with('success', 'User deleted.');

// Validation error
return redirect()->back()
    ->with('error', 'Please fix the validation errors.')
    ->withInput();
```

### Form Submission with Promise Toast

```vue
<script setup lang="ts">
import { useToast } from '@/composables/useToast'
import { useForm } from '@inertiajs/vue3'

const toast = useToast()
const form = useForm({ name: '', email: '' })

const submit = () => {
  const promise = new Promise((resolve, reject) => {
    form.post('/users', {
      onSuccess: () => resolve({ name: form.name }),
      onError: () => reject(new Error('Validation failed'))
    })
  })

  toast.promise(promise, {
    loading: 'Creating user...',
    success: (data) => `User ${data.name} created!`,
    error: 'Failed to create user'
  })
}
</script>
```

---

**Need help?** Check the [Sonner documentation](https://vue-sonner.vercel.app/) for more advanced features.
