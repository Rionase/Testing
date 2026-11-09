import type { RouteRecordRaw } from 'vue-router'
import LoginView from "../views/public/LoginView.vue";
import RegisterView from "@/views/public/RegisterView.vue";

const publicRoutes: RouteRecordRaw = {
    path: '/',
    children: [
        {
            path: 'login',
            name: 'login',
            component: LoginView,
            meta: { title: 'Login' }
        },
        {
            path: 'register',
            name: 'register',
            component: RegisterView,
            meta: { title: 'Register' }
        }
    ]
}

export default publicRoutes