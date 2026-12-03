export const APP_CONFIG = {
    API_BASE_URL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api',
    API_TIMEOUT: Number(import.meta.env.VITE_API_TIMEOUT) || 10000,
    PRIME_VUE_LISENCE_KEY: import.meta.env.VITE_PRIME_VUE_LISENCE_KEY,
    GOOGLE_CLIENT_ID: import.meta.env.VITE_GOOGLE_CLIENT_ID,
} as const