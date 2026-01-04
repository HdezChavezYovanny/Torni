<template>
    <v-layout>

        <v-app-bar color="primary" dark>
            <v-app-bar-title>Torniagro - Admin</v-app-bar-title>
            <v-spacer/>
            <v-btn color="secondary" variant="text" @click="goLanding">Landing</v-btn>
            <v-btn variant="text" @click="logout">Cerrar Sesión</v-btn>
        </v-app-bar>
       

        <v-main>
            <v-container>
                <router-view/>
            </v-container>
        </v-main>
    </v-layout>
</template>

<script setup>
import { useAuthStore } from '../stores/auth';
import { useRouter } from 'vue-router';

const auth = useAuthStore()
const router = useRouter()

const logout = async () => {
    await auth.logout()
    router.push({name:'landing'})
}

const goLanding = () => {
    router.push({name:'landing'})
}


</script>