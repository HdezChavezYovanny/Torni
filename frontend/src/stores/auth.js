import { defineStore } from 'pinia'
import { login as apiLogin, logout as apiLogout, me as apiMe } from '../services/auth'



export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        token: localStorage.getItem('token'),
        isAuthenticated: false,
        isReady: false
    }),

    actions: {
        async login(credentials) {
            const response = await apiLogin(credentials)

            const { token, user } = response.data
            
            this.token = token
            this.user = user
            this.isAuthenticated = true
            
            localStorage.setItem('token', token)

            return user
        },

        async logout() {
            try {
                await apiLogout()
            } catch (e) {
                
            }

            this.user = null
            this.token = null
            this.isAuthenticated = false
            this.isReady = true

            localStorage.removeItem('token')
        },

        async checkAuth() {
            if (!this.token) {
                this.isAuthenticated = false
                this.isReady = true
                return
            }

            try {
                const response = await apiMe()
                this.user = response.data.user
                this.isAuthenticated = true
                
            } catch (error) {
                this.user = null
                this.token = null
                this.isAuthenticated = false
                localStorage.removeItem('token')
            } finally {
                this.isReady = true
            
            }
        },

    },
    
})