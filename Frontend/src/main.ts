import { createApp } from 'vue'
import { createPinia } from 'pinia'
import vue3GoogleLogin from 'vue3-google-login'
import PrimeVue from 'primevue/config'
import ToastService from 'primevue/toastservice'
import 'primeicons/primeicons.css'
import Aura from '@primeuix/themes/aura'
import './assets/styles/scrollbar.css'
import router from './router'
import App from '@/views/App.vue'
import {APP_CONFIG} from "./constants/appConfig";

const app = createApp(App)

app.use(createPinia())
app.use(vue3GoogleLogin, {
    clientId: APP_CONFIG.GOOGLE_CLIENT_ID
})
app.use(PrimeVue, {
    theme: {
        preset: Aura,
        options: {
            darkModeSelector: '.my-app-dark'
        }
    },
    license: APP_CONFIG.PRIME_VUE_LISENCE_KEY
})

app.use(ToastService)
app.use(router)

app.mount('#app')