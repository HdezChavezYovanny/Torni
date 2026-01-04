<script setup>
import { ref } from 'vue'
import api from './services/api'
import { onMounted } from 'vue'
import { getProducts } from './services/products'

const products= ref(null)

const loadProducts = async () => {
  const response = await api.get('/products')
  products.value = response.data
}
</script>

<template>
  <v-app>
    <v-main>
      <router-view/>
      
    </v-main>
  </v-app>
</template>

<style scoped>

</style>
