<template>
  <div style="padding: 20px;">
    <h1>Catálogo de Productos</h1>
    
    <input v-model="busqueda" type="text" placeholder="Buscar producto..." style="margin-bottom: 20px; padding: 8px; width: 100%; max-width: 300px;" />

    <div v-if="cargando" style="text-align: center; padding: 50px; font-size: 1.5rem; color: gray;">
      ⏳ Cargando catálogo...
    </div>

    <div v-else>
      <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div v-for="producto in productosPaginados" :key="producto.id" style="border: 1px solid #ccc; padding: 15px; width: 220px; border-radius: 8px; text-align: center; background: white;">
          <img :src="producto.imagen_url || 'https://placehold.co/200x200?text=Sin+Imagen'" :alt="producto.nombre" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;" @error="e => e.target.src = 'https://placehold.co/200x200?text=Error'"/>
          <h3 style="margin: 10px 0;">{{ producto.nombre }}</h3>
          <p style="color: green; font-weight: bold; font-size: 1.2rem;">${{ producto.precio }}</p>
          <router-link :to="`/catalogo/${producto.id}`" style="display: block; margin-bottom: 10px; color: #007bff; text-decoration: none;">Ver Detalle</router-link>
          
          <button @click="carrito.agregar(producto)" style="display: block; padding: 8px; width: 100%; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
            <template v-if="carrito.cantidadDeProducto(producto.id) > 0">En carrito ({{ carrito.cantidadDeProducto(producto.id) }})</template>
            <template v-else>Agregar al carrito</template>
          </button>
        </div>
      </div>

      <div v-if="totalPaginas > 1" style="margin-top: 30px; display: flex; justify-content: center; gap: 15px; align-items: center;">
        <button @click="paginaActual--" :disabled="paginaActual === 1" style="padding: 8px 15px; cursor: pointer;">Anterior</button>
        <span>Página {{ paginaActual }} de {{ totalPaginas }}</span>
        <button @click="paginaActual++" :disabled="paginaActual === totalPaginas" style="padding: 8px 15px; cursor: pointer;">Siguiente</button>
      </div>

      <p v-if="productosFiltrados.length === 0">No se encontraron productos.</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '../plugins/axios'
import { useCarritoStore } from '../stores/carrito'

const productos = ref([])
const busqueda = ref('')
const carrito = useCarritoStore()
const cargando = ref(true)

// Variables de Paginación
const paginaActual = ref(1)
const itemsPorPagina = 10

onMounted(async () => {
  try {
    const { data } = await api.get('/productos')
    productos.value = data.data || data
  } catch (error) {
    console.error("Error:", error)
  } finally {
    cargando.value = false // Apagamos el spinner al terminar
  }
})

// 1. Filtramos primero
const productosFiltrados = computed(() => {
  return productos.value.filter(p => p.nombre.toLowerCase().includes(busqueda.value.toLowerCase()))
})

// 2. Matemáticas para la paginación
const totalPaginas = computed(() => Math.ceil(productosFiltrados.value.length / itemsPorPagina))

const productosPaginados = computed(() => {
  const inicio = (paginaActual.value - 1) * itemsPorPagina
  const fin = inicio + itemsPorPagina
  return productosFiltrados.value.slice(inicio, fin)
})
</script>