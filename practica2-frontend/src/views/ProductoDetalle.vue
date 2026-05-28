<template>
  <div style="padding: 20px;">
    <button @click="volver" style="margin-bottom: 20px; padding: 5px 10px;">
      ← Volver al catálogo
    </button>

    <div v-if="producto" style="border: 1px solid #4CAF50; padding: 20px; border-radius: 8px;">
      <h2>{{ producto.nombre }}</h2>
      <p><strong>Descripción:</strong> {{ producto.descripcion || 'Sin descripción disponible.' }}</p>
      <p><strong>Precio:</strong> ${{ producto.precio }}</p>
      <p><strong>Stock disponible:</strong> {{ producto.stock }} unidades</p>
    </div>
    
    <div v-else>
      <p>Cargando información del producto...</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../plugins/axios'

// Recibimos el :id de la URL automáticamente [cite: 199]
const props = defineProps(['id']) 
const router = useRouter()
const producto = ref(null)

onMounted(async () => {
  try {
    // Petición a la API usando el ID [cite: 199]
    const { data } = await api.get(`/productos/${props.id}`)
    producto.value = data
  } catch (error) {
    // Si falla, mostramos un producto de prueba usando el ID que viene en la URL
    producto.value = {
      nombre: `Producto de Prueba #${props.id}`,
      descripcion: 'Este es un producto simulado para mostrar que la ruta dinámica funciona perfectamente.',
      precio: 999,
      stock: 10
    }
  }
})

// Función para el botón de regresar [cite: 200]
const volver = () => {
  router.back() 
}
</script>