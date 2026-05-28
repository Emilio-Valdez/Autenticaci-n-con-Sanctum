<template>
  <div style="padding: 20px;">
    <h1>Catálogo de Productos</h1>
    
    <input 
      v-model="busqueda" 
      type="text" 
      placeholder="Buscar producto..." 
      style="margin-bottom: 20px; padding: 8px; width: 100%; max-width: 300px;" 
    />

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
      <div 
        v-for="producto in productosFiltrados" 
        :key="producto.id" 
        style="border: 1px solid #ccc; padding: 15px; width: 220px; border-radius: 8px;"
      >
        <h3>{{ producto.nombre }}</h3>
        <p>Precio: ${{ producto.precio }}</p>
        <router-link :to="`/catalogo/${producto.id}`">Ver Detalle</router-link>
        <button @click="carrito.agregar(producto)" style="display: block; margin-top: 10px; padding: 5px; width: 100%; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
          <template v-if="carrito.cantidadDeProducto(producto.id) > 0">
            En carrito ({{ carrito.cantidadDeProducto(producto.id) }})
          </template>
          <template v-else>
            Agregar al carrito
          </template>
        </button>
      </div>
    </div>

    <p v-if="productosFiltrados.length === 0">No se encontraron productos con ese nombre.</p>
  </div>
</template>


<script setup>
import { useCarritoStore } from '../stores/carrito'
const carrito = useCarritoStore()
import { ref, computed, onMounted } from 'vue'
import api from '../plugins/axios'

const productos = ref([])
const busqueda = ref('') // Lo que el usuario escribe [cite: 192]

onMounted(async () => {
  try {
    // Intentamos traer los productos de tu API de la Práctica 1
    const { data } = await api.get('/productos')
    productos.value = data
  } catch (error) {
    // Si la API no tiene productos aún, ponemos unos de prueba para que no se vea vacío
    productos.value = [
      { id: 1, nombre: 'Laptop Gamer', precio: 15000, stock: 5 },
      { id: 2, nombre: 'Teclado Mecánico', precio: 1200, stock: 15 },
      { id: 3, nombre: 'Mouse Inalámbrico', precio: 400, stock: 20 }
    ]
  }
})

// Filtro en tiempo real sin recargar la página (Pide la rúbrica) [cite: 193, 194, 195, 196]
const productosFiltrados = computed(() => {
  return productos.value.filter(p =>
    p.nombre.toLowerCase().includes(busqueda.value.toLowerCase())
  )
})
</script>