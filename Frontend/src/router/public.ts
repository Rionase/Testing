import type { RouteRecordRaw } from 'vue-router'
import SignUp from "@/views/public/SignUp.vue";
import SignIn from "@/views/public/SignIn.vue";
import SignOut from "@/views/public/SignOut.vue";
import AdminSignIn from "@/views/public/AdminSignIn.vue";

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
        },
        {
            path: 'admin/sign-in',
            name: 'admin/sign-up',
            component: AdminSignIn,
            meta: { title: 'Admin Sign In' }
        },
    ]
}

export default publicRoutes