<template>
    <v-container class="text-center mt-16">
        <h1 class="text-h3 font-weight-bold mb-4" >
            Torniagro
        </h1>

        <p class="text-subtitle-1 mb-8">
            Plataforma de gestión y venta de Tornillería
        </p>

        <v-btn
        color="primary"
        size="large"
        @click="$router.push({name:'login'})"
        >
        Iniciar Sesión
        </v-btn>
        
    </v-container>
</template>