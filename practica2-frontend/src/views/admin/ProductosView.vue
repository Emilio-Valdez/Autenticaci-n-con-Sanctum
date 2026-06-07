<template>
  <div style="padding: 20px; max-width: 600px; margin: 0 auto;">
    <h2>Agregar Nuevo Producto</h2>
    
    <div v-if="mensaje" :style="{ background: mensaje.includes('❌') ? '#f8d7da' : '#d4edda', color: mensaje.includes('❌') ? '#721c24' : '#155724', padding: '10px', borderRadius: '5px', marginBottom: '15px', textAlign: 'center', fontWeight: 'bold' }">
      {{ mensaje }}
    </div>

    <form @submit.prevent="onSubmit" style="display: flex; flex-direction: column; gap: 15px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
      
      <InputField label="Nombre del producto" v-model="nombre" :error="errors.nombre || erroresServidor.nombre?.[0]" placeholder="Ej. Casco Biker" />
      <InputField label="Descripción" v-model="descripcion" :error="errors.descripcion || erroresServidor.descripcion?.[0]" />
      
      <div style="display: flex; flex-direction: column; gap: 5px;">
        <label style="font-size: 0.9rem; font-weight: bold;">Categoría</label>
        <select v-model="categoria_id" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;" :style="errors.categoria_id || erroresServidor.categoria_id ? 'border-color: red;' : ''">
          <option value="" disabled>-- Selecciona --</option>
          <option v-for="cat in categorias" :key="cat.id" :value="cat.id">{{ cat.nombre }}</option>
        </select>
        <span v-if="errors.categoria_id || erroresServidor.categoria_id" style="color: red; font-size: 0.8rem;">{{ errors.categoria_id || erroresServidor.categoria_id?.[0] }}</span>
      </div>

      <div style="display: flex; gap: 10px;">
        <div style="flex: 1;">
          <InputField label="Precio ($)" type="number" v-model="precio" :error="errors.precio || erroresServidor.precio?.[0]" />
        </div>
        <div style="flex: 1;">
          <InputField label="Stock" type="number" v-model="stock" :error="errors.stock || erroresServidor.stock?.[0]" />
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 5px;">
        <label style="font-weight: bold; margin-top: 10px;">Foto de portada (Opcional):</label>
        <input type="file" accept="image/*" @change="onImageChange" />
        <span v-if="erroresServidor.imagen" style="color: red; font-size: 0.8rem;">{{ erroresServidor.imagen[0] }}</span>
      </div>

      <button type="submit" v-can="'crear'" :disabled="cargando" style="background: #4CAF50; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px;">
        <span v-if="cargando">⏳ Guardando...</span>
        <span v-else>Guardar producto</span>
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useForm, useField } from 'vee-validate'
import { productoSchema } from '../../schemas/productoSchema'
import InputField from '../../components/InputField.vue'
import api from '../../plugins/axios'

// Configuración de VeeValidate
const { handleSubmit, errors, resetForm } = useForm({
  validationSchema: productoSchema
})

// Mapeo de campos para VeeValidate [cite: 481-487]
const { value: nombre } = useField('nombre')
const { value: descripcion } = useField('descripcion')
const { value: precio } = useField('precio')
const { value: stock } = useField('stock')
const { value: categoria_id } = useField('categoria_id')

// Estado adicional
const imagen = ref(null)
const cargando = ref(false)
const mensaje = ref('')
const categorias = ref([])
const erroresServidor = ref({})

onMounted(async () => {
  const { data } = await api.get('/categorias')
  categorias.value = data.data
})

const onImageChange = (e) => {
  imagen.value = e.target.files[0] || null
}

// Envío del formulario interceptado por VeeValidate
const onSubmit = handleSubmit(async (values) => {
  cargando.value = true
  erroresServidor.value = {}
  
  try {
    const fd = new FormData()
    fd.append('nombre', values.nombre)
    fd.append('descripcion', values.descripcion || '')
    fd.append('precio', values.precio)
    fd.append('stock', values.stock)
    fd.append('categoria_id', values.categoria_id)
    if (imagen.value) fd.append('imagen', imagen.value)

    await api.post('/productos', fd, { headers: { 'Content-Type': 'multipart/form-data' } })

    mensaje.value = '¡Producto creado con éxito!'
    setTimeout(() => { mensaje.value = '' }, 3000)
    resetForm()
    imagen.value = null
  } catch (error) {
    if (error.response?.status === 422) {
      // Si Laravel rebota la petición, guardamos sus mensajes para mostrarlos [cite: 496]
      erroresServidor.value = error.response.data.errors
      mensaje.value = '❌ Revisa los errores en el formulario.'
    } else {
      mensaje.value = '❌ Ocurrió un error inesperado.'
    }
  } finally {
    cargando.value = false
  }
})
</script>