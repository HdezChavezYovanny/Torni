import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import AdminLayout from '../layouts/AdminLayout.vue'
import ProductsView from '../views/admin/ProductsView.vue'
import LoginView from '../views/LoginView.vue'
import LandingView from '../views/LandingView.vue'


const routes = [
    {
        path: '/',
        name: 'landing',
        component: LandingView,
    },
    {
        path: '/login',
        name: 'login',
        component: LoginView,
        meta: {guest:true},
    },
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true},
        children: [
            {
                path: 'products',
                name: 'admin-products',
                component: ProductsView,
            },
        ],
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach(async (to, from, next) => {

    const auth = useAuthStore()
    
    //validación inicial
    if (!auth.isReady) {
        await auth.checkAuth()
    }
    //rutas protegidas
    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return next ({name:'login'})
    }

    //usuario logueado no debe poder volver a log in
    if (to.meta.guest && auth.isAuthenticated) {
        return next ({ name: 'landing'})
    }

    next()
})

router.afterEach((to) => {
    const auth = useAuthStore()

    if (auth.isAuthenticated && to.name === 'login') {
        if (auth.user?.role === 'admin') {
            router.replace({name: 'admin-products'})
        } else {
            router.replace({name:'landing'})
        }
    }
})

export default router