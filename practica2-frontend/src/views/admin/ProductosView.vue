<template>
  <div style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <h2>Agregar Nuevo Producto</h2>
    
    <div v-if="mensaje" style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-weight: bold;">
      {{ mensaje }}
    </div>

    <form @submit.prevent="guardar" style="display: flex; flex-direction: column; gap: 15px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
      <input v-model="form.nombre" placeholder="Nombre del producto" required style="padding: 8px;" />
      <input v-model="form.descripcion" placeholder="Descripción" style="padding: 8px;" />
      
      <!-- MAGIA AQUÍ: El Select de Categorías -->
      <select v-model="form.categoria_id" style="padding: 8px;" required>
        <option value="">-- Selecciona una categoría --</option>
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
          {{ cat.nombre }}
        </option>
      </select>

      <div style="display: flex; gap: 10px;">
        <input v-model="form.precio" type="number" step="0.01" placeholder="Precio ($)" required style="padding: 8px; flex: 1;" />
        <input v-model="form.stock" type="number" placeholder="Stock disponible" required style="padding: 8px; flex: 1;" />
      </div>

      <label style="font-weight: bold; margin-top: 10px;">Foto de portada (Opcional):</label>
      <input type="file" accept="image/*" @change="onImageChange" />

      <div v-if="preview" style="text-align: center; margin-top: 10px;">
        <img :src="preview" alt="Preview" style="max-width: 200px; border: 2px dashed #ccc; border-radius: 8px; padding: 5px;" />
      </div>

      <button type="submit" :disabled="cargando" style="background: #4CAF50; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
        <span v-if="cargando">⏳ Guardando...</span>
        <span v-else>Guardar producto</span>
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import api from '../../plugins/axios'

const form = reactive({ nombre: '', precio: '', descripcion: '', stock: '', categoria_id: '' })
const imagen = ref(null)
const preview = ref(null)
const cargando = ref(false)
const mensaje = ref('')
const categorias = ref([]) // Guardará las categorías de la BD

// Cargar categorías al entrar a la página
onMounted(async () => {
  try {
    const { data } = await api.get('/categorias')
    categorias.value = data.data
  } catch (error) {
    console.error(error)
  }
})

const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  imagen.value = file
  preview.value = URL.createObjectURL(file) 
}

const guardar = async () => {
  cargando.value = true
  try {
    const fd = new FormData()
    fd.append('nombre', form.nombre)
    fd.append('descripcion', form.descripcion)
    fd.append('precio', form.precio)
    fd.append('stock', form.stock)
    fd.append('categoria_id', form.categoria_id) // Enviamos la categoría
    if (imagen.value) fd.append('imagen', imagen.value)

    await api.post('/productos', fd, { headers: { 'Content-Type': 'multipart/form-data' } })

    mensaje.value = '¡Producto creado con éxito!'
    setTimeout(() => { mensaje.value = '' }, 3000)
    
    form.nombre = ''; form.descripcion = ''; form.precio = ''; form.stock = ''; form.categoria_id = ''
    imagen.value = null; preview.value = null

  } catch (error) {
    mensaje.value = '❌ Ocurrió un error.'
    setTimeout(() => { mensaje.value = '' }, 3000)
  } finally {
    cargando.value = false
  }
}
</script>