import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { authService } from '@/services/authService'
import type {TAdminLoginPayload, TGoogleAuthPayload, TLoginPayload, TRegisterPayload} from '@/types/services/auth'
import type { TUserGetMe } from "@/types/stores/authStore";
import {ROLES} from "@/constants/roles";

export const useAuthStore = defineStore('auth', () => {
    const user = ref<TUserGetMe | null>(null)

    const currentRole = computed(() => {
        if (!user.value) return ROLES.GUEST
        return user.value.role_name
    })

    const isAdmin = computed(() => currentRole.value === ROLES.ADMIN)
    const isCustomer = computed(() => currentRole.value === ROLES.CUSTOMER)
    const isGuest = computed(() => !user.value)

    const hasAnyRole = (allowedRoles: string[]): boolean => {
        return allowedRoles.includes(currentRole.value)
    }

    const getToken = (): string|null => {
        return localStorage.getItem('token')
    }

    const clearAuth = () => {
        user.value = null
        localStorage.removeItem('token')
    }

    const login = async (payload: TLoginPayload) => {
        const data = await authService.login(payload)
        clearAuth()
        localStorage.setItem('token', data.token)
    }

    const register = async (payload: TRegisterPayload) => {
        const data = await authService.register(payload)
        clearAuth()
        localStorage.setItem('token', data.token)
    }

    const googleAuth = async (payload: TGoogleAuthPayload) => {
        const data = await authService.googleAuth(payload)
        clearAuth()
        localStorage.setItem('token', data.token)
    }

    const adminLogin = async (payload: TAdminLoginPayload) => {
        const data = await authService.adminLogin(payload)
        clearAuth()
        localStorage.setItem('token', data.token)
    }

    const getMe = async () => {
        try {
            const data = await authService.getMe()
            user.value = {
                id_user: data.id_user,
                role_name: data.role_name,
                name: data.name
            }
        } catch (error) {
            clearAuth()
            throw error
        }
    }

    const logout = async () => {
        try {
            await authService.logout()
        } finally {
            clearAuth()
        }
    }

    return { user, currentRole, isAdmin, isCustomer, isGuest, hasAnyRole, getToken, clearAuth, login, register, googleAuth, adminLogin, getMe, logout }
})