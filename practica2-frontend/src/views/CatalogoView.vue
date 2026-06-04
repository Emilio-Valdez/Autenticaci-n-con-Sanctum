<template>
  <div style="padding: 20px; display: flex; gap: 20px; align-items: flex-start;">
    
    <div style="width: 250px; flex-shrink: 0;">
      <FiltrosPanel :filtros="filtros" />
    </div>

    <div style="flex: 1;">
      <h1 style="margin-top: 0;">Catálogo de Productos</h1>
      
      <div v-if="cargando" style="text-align: center; padding: 50px; font-size: 1.5rem; color: gray;">
        ⏳ Cargando productos...
      </div>

      <div v-else>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
          <div v-for="producto in resultado.data" :key="producto.id" style="border: 1px solid #ccc; padding: 15px; border-radius: 8px; text-align: center; background: white;">
            <img :src="producto.imagen_url || 'https://placehold.co/200x200?text=Sin+Imagen'" :alt="producto.nombre" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;"/>
            <span v-if="producto.categoria" style="background: #ff9800; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;">
              {{ producto.categoria.nombre }}
            </span>
            <h3 style="margin: 10px 0; font-size: 1.1rem; height: 40px; overflow: hidden;">{{ producto.nombre }}</h3>
            <p style="color: green; font-weight: bold; font-size: 1.2rem;">${{ producto.precio }}</p>
            
            <button @click="carrito.agregar(producto)" style="display: block; margin-top: 10px; padding: 8px; width: 100%; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
              Agregar al carrito
            </button>
          </div>
        </div>

        <p v-if="resultado.data.length === 0" style="text-align: center; padding: 40px; color: gray;">
          No se encontraron productos con estos filtros.
        </p>

        <PaginacionNav :meta="resultado.meta" @cambio-pagina="filtros.pagina = $event" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../plugins/axios'
import { useCarritoStore } from '../stores/carrito'
import { useFiltros } from '../composables/useFiltros'
import FiltrosPanel from '../components/FiltrosPanel.vue'
import PaginacionNav from '../components/PaginacionNav.vue'

const route = useRoute()
const carrito = useCarritoStore()
const { filtros } = useFiltros() // Invocamos nuestro cerebro

const resultado = ref({ data: [], meta: {} }) // Laravel ahora nos manda 'data' y 'meta' [cite: 327-338]
const cargando = ref(false)

// Función para pedirle al cocinero exactamente lo que dicen los filtros [cite: 373-390]
const cargarProductos = async () => {
  cargando.value = true
  try {
    const { data } = await api.get('/productos', {
      params: {
        busqueda: filtros.busqueda,
        categoria_id: filtros.categoria_id,
        precio_min: filtros.precio_min,
        precio_max: filtros.precio_max,
        orden: filtros.orden,
        dir: filtros.dir,
        page: filtros.pagina // Importante: Laravel usa 'page' por defecto
      }
    })
    resultado.value = data
  } catch (error) {
    console.error("Error al cargar:", error)
  } finally {
    cargando.value = false
  }
}

// Magia pura: Le decimos a Vue que vigile la URL. Si cambia, volvemos a cargar [cite: 391-392]
watch(() => route.query, cargarProductos, { immediate: true })

// Magia extra: Si el usuario cambia cualquier filtro (menos la página), regresamos a la página 1
watch(() => [filtros.busqueda, filtros.categoria_id, filtros.precio_min, filtros.precio_max, filtros.orden], () => {
  filtros.pagina = 1
})
</script>