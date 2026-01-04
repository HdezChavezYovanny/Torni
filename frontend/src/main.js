import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { useAuthStore } from './stores/auth'
import App from './App.vue'
import { vuetify } from './plugins/vuetify'
import router from './router'
import '@mdi/font/css/materialdesignicons.css'
import './assets/main.css'

const pinia = createPinia()
const app = createApp(App)
app.use(pinia)
const auth = useAuthStore()

auth.checkAuth().finally(() => {
    app
        .use(vuetify)
        .use(router)
        .mount('#app')
})

