import type { RouteRecordRaw } from 'vue-router'
import LoginView from "../views/public/LoginView.vue";

const publicRoutes: RouteRecordRaw = {
    path: '/',
    children: [
        {
            path: 'login',
            name: 'login',
            component: LoginView,
            meta: { title: 'Login' }
        }
    ]
}

export default publicRoutes