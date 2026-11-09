import { apiClient } from './apiClient'
import type {TLoginPayload, TLoginResponse, TRegisterPayload, TRegisterResponse} from '@/types/services/auth'

export const authService = {

    async login(payload: TLoginPayload): Promise<TLoginResponse['data']> {

        const response = await apiClient.post<TLoginResponse>('auth/login', payload)
        const result = response.data.data
        localStorage.setItem('token', result.token)

        return result
    },

    async register(payload: TRegisterPayload): Promise<TRegisterResponse['data']> {

        const response = await apiClient.post<TLoginResponse>('auth/register', payload)
        const result = response.data.data
        localStorage.setItem('token', result.token)

        return result
    },

    getToken(): string | null {
        return localStorage.getItem('token')
    }
}