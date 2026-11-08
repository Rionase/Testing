import { useToast } from 'primevue/usetoast'

export type ToastType = 'success' | 'error' | 'warn' | 'info'

export type ToastOptions = {
    title?: string // Dibuat opsional
    description?: string
    type?: ToastType
    isSticky?: boolean
    duration?: number
}

const DEFAULT_DURATION = 3000

// Mapping label judul default berdasarkan ToastType
const DEFAULT_TITLES: Record<ToastType, string> = {
    success: 'Success',
    error: 'Error',
    warn: 'Warning',
    info: 'Info'
} as const

export function useToastNotification() {
    const toast = useToast()

    const showToast = (options: ToastOptions, defaultType: ToastType = 'success') => {
        const {
            title,
            description,
            type = defaultType,
            isSticky = false,
            duration = DEFAULT_DURATION
        } = options

        // Menggunakan title yang di-pass, atau fallback ke title default sesuai type
        const toastTitle = title || DEFAULT_TITLES[type]

        toast.add({
            severity: type,
            summary: toastTitle,
            detail: description,
            life: isSticky ? undefined : duration
        })
    }

    return {
        createSuccessToast: (options: ToastOptions) => showToast(options, 'success'),
        createErrorToast: (options: ToastOptions) => showToast(options, 'error'),
        createWarningToast: (options: ToastOptions) => showToast(options, 'warn'),
        createInfoToast: (options: ToastOptions) => showToast(options, 'info')
    }
}