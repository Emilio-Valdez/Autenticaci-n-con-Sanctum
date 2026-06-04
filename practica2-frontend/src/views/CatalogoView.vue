<template>
  <div style="padding: 20px;">
    <h1>Catálogo de Productos</h1>
    
    <!-- Pestañas de Categorías -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; overflow-x: auto; padding-bottom: 10px;">
      <button 
        @click="cargarTodos" 
        :style="{ background: categoriaActiva === null ? '#007bff' : '#eee', color: categoriaActiva === null ? 'white' : 'black', padding: '10px 15px', border: 'none', borderRadius: '5px', cursor: 'pointer' }"
      >
        Todos
      </button>
      <button 
        v-for="cat in categorias" 
        :key="cat.id"
        @click="filtrarPorCategoria(cat)"
        :style="{ background: categoriaActiva === cat.id ? '#007bff' : '#eee', color: categoriaActiva === cat.id ? 'white' : 'black', padding: '10px 15px', border: 'none', borderRadius: '5px', cursor: 'pointer' }"
      >
        {{ cat.nombre }}
      </button>
    </div>

    <input v-model="busqueda" type="text" placeholder="Buscar producto..." style="margin-bottom: 20px; padding: 8px; width: 100%; max-width: 300px;" />

    <div v-if="cargando" style="text-align: center; padding: 50px; font-size: 1.5rem; color: gray;">
      ⏳ Cargando productos...
    </div>

    <div v-else>
      <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div v-for="producto in productosPaginados" :key="producto.id" style="border: 1px solid #ccc; padding: 15px; width: 220px; border-radius: 8px; text-align: center; background: white;">
          <img :src="producto.imagen_url || 'https://placehold.co/200x200?text=Sin+Imagen'" :alt="producto.nombre" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;"/>
          
          <!-- Mostramos la etiqueta de la categoría -->
          <span v-if="producto.categoria" style="background: #ff9800; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;">
            {{ producto.categoria.nombre }}
          </span>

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
const categorias = ref([])
const busqueda = ref('')
const categoriaActiva = ref(null)
const carrito = useCarritoStore()
const cargando = ref(true)

const paginaActual = ref(1)
const itemsPorPagina = 10

onMounted(async () => {
  await cargarCategorias()
  await cargarTodos()
})

const cargarCategorias = async () => {
  try {
    const { data } = await api.get('/categorias')
    categorias.value = data.data
  } catch (error) {
    console.error(error)
  }
}

const cargarTodos = async () => {
  cargando.value = true
  categoriaActiva.value = null
  paginaActual.value = 1
  try {
    const { data } = await api.get('/productos')
    productos.value = data.data || data
  } catch (error) {
    console.error(error)
  } finally {
    cargando.value = false
  }
}

// Filtra directo desde el backend
const filtrarPorCategoria = async (cat) => {
  cargando.value = true
  categoriaActiva.value = cat.id
  paginaActual.value = 1
  try {
    const { data } = await api.get(`/categorias/${cat.id}/productos`)
    productos.value = data.data
  } catch (error) {
    console.error(error)
  } finally {
    cargando.value = false
  }
}

const productosFiltrados = computed(() => {
  return productos.value.filter(p => p.nombre.toLowerCase().includes(busqueda.value.toLowerCase()))
})

const totalPaginas = computed(() => Math.ceil(productosFiltrados.value.length / itemsPorPagina))

const productosPaginados = computed(() => {
  const inicio = (paginaActual.value - 1) * itemsPorPagina
  const fin = inicio + itemsPorPagina
  return productosFiltrados.value.slice(inicio, fin)
})
</script>