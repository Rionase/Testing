import axios, { type AxiosInstance, AxiosError } from 'axios'
import { TApiErrorResponse } from "@/types/services/api";
import { APP_CONFIG } from "@/constants/appConfig";

export const apiClient: AxiosInstance = axios.create({
    baseURL: APP_CONFIG.API_BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json'
    },
    timeout: APP_CONFIG.API_TIMEOUT
})

// Request Interceptor: Menambahkan Bearer Token dari localStorage (jika ada)
apiClient.interceptors.request.use(
    (config) => {
        const token = localStorage.getItem('token')
        if (token) {
            config.headers.Authorization = `Bearer ${token}`
        }
        return config
    },
    (error) => Promise.reject(error)
)

// Response Interceptor: Mengurai pesan error dari backend
apiClient.interceptors.response.use(
    (response) => response,
    (error: AxiosError<TApiErrorResponse>) => {
        const errorMessage = error.response?.data?.message || 'Something went wrong. Please try again.'
        return Promise.reject(new Error(errorMessage))
    }
)