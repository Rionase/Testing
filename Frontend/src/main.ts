import { createApp } from 'vue'
import { createPinia } from 'pinia'
import PrimeVue from 'primevue/config'
import ToastService from 'primevue/toastservice'
import Aura from '@primeuix/themes/aura'
import router from './router'
import App from '@/views/App.vue'
import {APP_CONFIG} from "./constants/appConfig";

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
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