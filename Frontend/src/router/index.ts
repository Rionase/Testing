import {createRouter, createWebHistory, Router, RouteRecordRaw} from 'vue-router'
import publicRoutes from "./public";
import {useAuthStore} from "@/stores/authStore";

const routes: Array<RouteRecordRaw> = [
    publicRoutes,
    {
        path: '/:pathMatch(.*)*',
        redirect: '/not-found'
    }
]

const router: Router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
})

router.beforeEach(async (to) => {
    const authStore = useAuthStore()

    if (authStore.getToken() && !authStore.user) {
        try {
            await authStore.getMe()
        } catch {
            authStore.clearAuth()
        }
    }

    const allowedRoles = to.meta.roles as string[] | undefined
    if (!allowedRoles) return true

    if (authStore.hasAnyRole(allowedRoles)) {
        return true
    }

    if (authStore.isGuest) {
        return '/sign-in'
    } else if (authStore.isAdmin) {
        return '/admin'
    } else if (authStore.isCustomer) {
        return '/'
    }

    return '/not-found'
})

export default router