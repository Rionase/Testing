import type { RouteRecordRaw } from 'vue-router'
import SignUp from "@/views/public/SignUp.vue";
import SignIn from "@/views/public/SignIn.vue";

const publicRoutes: RouteRecordRaw = {
    path: '/',
    children: [
        {
            path: 'sign-in',
            name: 'sign-in',
            component: SignIn,
            meta: { title: 'Sign In' }
        },
        {
            path: 'sign-up',
            name: 'sign-up',
            component: SignUp,
            meta: { title: 'Sign Up' }
        }
    ]
}

export default publicRoutes