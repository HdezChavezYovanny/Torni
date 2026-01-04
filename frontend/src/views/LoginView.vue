<template>
    <v-container class="fill-height bg-surface" fluid >
        <v-row align="center" justify="center">
            <v-col cols="12" sm="8" md="4">
                <v-card color="secondary mx-auto" >

                    <v-card-title class="text-surface font-weight-bold">Iniciar Sesión</v-card-title>
                    <v-card-text>
                        <v-text-field
                            label="Email"
                            v-model="form.email"
                            required
                            variant="outlined"
                            color="accent"
                            density="comfortable"
                            append-inner-icon="mdi-at"
                            placeholder="bienvenido@torniagro.com"
                            clearable
                        />
                        <v-text-field
                            label="Password"
                            type="password"
                            v-model="form.password"
                            required
                            variant="outlined"
                            color="accent"
                            density="comfortable"
                            append-inner-icon="mdi-safe"
                            clearable
                            
                        />
                    </v-card-text>

                    <v-card-actions>
                        <v-btn
                        color="accent"
                        variant="flat"
                        elevation="12"
                        rounded="lg"
                        block
                        :loading="loading"
                        @click.prevent="submit"
                        >
                            Entrar
                            
                        </v-btn>

                    </v-card-actions>

                    <v-alert
                        v-if="error"
                        type="error"
                        class="ma-4"
                    >
                    {{ error }}
                    </v-alert>
                </v-card>
            </v-col>
        </v-row>
    </v-container>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore} from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const loading = ref(false)
const error = ref(null)

const form = ref({
    email: '',
    password: '',
})

const submit = async () => {
    loading.value = true
    error.value = null

    try {
        const user = await auth.login(form.value)

        if (user.role === 'admin' || user.is_admin === true) {
            router.replace({ name: 'admin-products' })
        } else {
            router.replace({ name: 'landing' })
        }
    
    } catch (e) {
        error.value= 'Credenciales incorrectas.'
        //manejar error 402 / 401
    } finally {
        loading.value=false
    }
}

</script>