<template>
    <v-card color="surface">
        <v-card-title class="text-primary font-weight-bold">
            Productos
        </v-card-title>
        <v-text-field
                v-model="search"
                variant="outlined"
                max-width="344"
                color="accent"
                density="compact"
                class="ma-2"
                label="Buscar Producto..."
                placeholder="Tornillo..."
                clearable
                prepend-inner-icon="mdi-magnify"
        />

        <v-data-table-server
        
            :headers="headers"
            :items="products"
            :items-length="total"
            :loading="loading"
            v-model:items-per-page="perPage"
            v-model:page="page"
            :sort-by="sortBy"
            item-key="id"
            show-current-page
            show-select
            show-first-last-page
            
            @update:options="loadProducts"
        >
            
                

            
        </v-data-table-server>
        

    </v-card>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { getProducts } from '../../services/products';

const products = ref([])
const total = ref(0)
const loading = ref(false)

const page = ref(1)
const perPage = ref(20)
const search = ref('')

let debounceTimeout = null
watch(search, (value) => {
    if (value.length > 0 && value.length < 3) return
    if (debounceTimeout) clearTimeout(debounceTimeout)

    debounceTimeout = setTimeout(() => {
        page.value = 1
        loadProducts()
    }, 1000)
})

const headers = [
    { title: 'ID', key: 'id', sortable:true },
    { title: 'Nombre', key: 'name', sortable:true },
    { title: 'Precio', key: 'price', sortable:true },
    { title: 'Stock', key: 'stock', sortable:true },
    { title: 'Activo', key: 'is_active', sortable:false },
]

const loadProducts = async (options = {}) => {
    loading.value = true

    const {
        page: newPage,
        itemsPerPage,
        sortBy = [],
    } = options

    if (newPage) page.value = newPage
    if (itemsPerPage) perPage.value = itemsPerPage

    const sort = sortBy[0] || {}

    try {
        const response = await getProducts({
            page: page.value,
            per_page: perPage.value,
            sort_by: sort.key ?? 'id',
            sort_dir: sort.order ?? 'asc',
            search: search.value || undefined,
        })

        products.value = response.data.data
        total.value=response.data.total
    } finally {
        loading.value=false
    }
}

onMounted(() => {
    loadProducts()
})

</script>