import type { TApiResponse } from './api'

export type TLoginPayload = {
    email: string
    password: string
}

export type TLoginResponse = TApiResponse<{
    token: string
}>

export type TRegisterPayload = {
    email: string
    password: string
    confirm_password: string
}

export type TRegisterResponse = TApiResponse<{
    token: string
}>

export type TGoogleAuthPayload = {
    access_token: string
}

export type TGoogleAuthResponse = TApiResponse<{
    token: string
}>

export type TAdminLoginPayload = {
    username: string
    password: string
}

export type TGetMeResponse = TApiResponse<{
    id_user: number
    role_name: string
    name: string | null
}>