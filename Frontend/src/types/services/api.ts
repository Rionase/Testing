export type TApiErrorResponse = {
    message: string
}

export type TApiResponse<T> = {
    message: string | null
    data: T
}