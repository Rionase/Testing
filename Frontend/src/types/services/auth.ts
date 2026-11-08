import type { TApiResponse } from './api'

export type TLoginPayload = {
    email: string
    password: string
}

export type TLoginResponse = TApiResponse<{
    token: string
}>