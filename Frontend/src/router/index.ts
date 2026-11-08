import {createRouter, createWebHistory, Router, RouteRecordRaw} from 'vue-router'
import publicRoutes from "./public";

const routes: Array<RouteRecordRaw> = [
    publicRoutes
]

const router: Router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes,
})

export default router