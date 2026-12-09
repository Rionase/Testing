import type { RouteRecordRaw } from 'vue-router'
import SignUp from "@/views/public/SignUp.vue";
import SignIn from "@/views/public/SignIn.vue";
import AdminSignIn from "@/views/public/AdminSignIn.vue";
import {ROLES} from "@/constants/roles";
import NotFound from "@/views/public/NotFound.vue";

const publicRoutes: RouteRecordRaw = {
    path: '/',
    children: [
        {
            path: 'sign-in',
            name: 'sign-in',
            component: SignIn,
            meta: { title: 'Sign In', roles: [ROLES.GUEST] }
        },
        {
            path: 'sign-up',
            name: 'sign-up',
            component: SignUp,
            meta: { title: 'Sign Up', roles: [ROLES.GUEST] }
        },
        {
            path: 'admin/sign-in',
            name: 'admin/sign-in',
            component: AdminSignIn,
            meta: { title: 'Admin Sign In', roles: [ROLES.GUEST] }
        },
        {
            path: 'not-found',
            name: 'not-found',
            component: NotFound
        },
    ]
}

export default publicRoutes