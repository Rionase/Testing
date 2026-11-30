import { apiClient } from './apiClient'
import type {
    TGetMeResponse,
    TLoginPayload,
    TLoginResponse,
    TRegisterPayload,
    TRegisterResponse
} from '@/types/services/auth'

export const authService = {

    async login(payload: TLoginPayload): Promise<TLoginResponse['data']> {

        const response = await apiClient.post<TLoginResponse>('auth/login', payload)
        return response.data.data
    },

    async register(payload: TRegisterPayload): Promise<TRegisterResponse['data']> {

        const response = await apiClient.post<TLoginResponse>('auth/register', payload)
        return response.data.data
    },

    async getMe(): Promise<TGetMeResponse['data']> {

        const response = await apiClient.get('auth/me')
        return response.data.data
    },

    async logout(): Promise<void> {

        await apiClient.get('auth/logout')
    }
}