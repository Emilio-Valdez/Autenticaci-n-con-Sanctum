<template>
  <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #ddd; display: flex; flex-direction: column; gap: 15px;">
    <h3>Filtros</h3>
    
    <div>
      <label style="font-size: 0.9rem; font-weight: bold;">Búsqueda</label>
      <input type="text" :value="filtros.busqueda" @input="onSearch" placeholder="Buscar..." style="width: 100%; padding: 8px;" />
    </div>

    <div>
      <label style="font-size: 0.9rem; font-weight: bold;">Categoría</label>
      <select v-model="filtros.categoria_id" style="width: 100%; padding: 8px;">
        <option value="">Todas</option>
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id">{{ cat.nombre }}</option>
      </select>
    </div>

    <div style="display: flex; gap: 10px;">
      <div style="flex: 1;">
        <label style="font-size: 0.9rem; font-weight: bold;">Mínimo ($)</label>
        <input type="number" v-model="filtros.precio_min" style="width: 100%; padding: 8px;" />
      </div>
      <div style="flex: 1;">
        <label style="font-size: 0.9rem; font-weight: bold;">Máximo ($)</label>
        <input type="number" v-model="filtros.precio_max" style="width: 100%; padding: 8px;" />
      </div>
    </div>

    <div>
      <label style="font-size: 0.9rem; font-weight: bold;">Ordenar por</label>
      <select v-model="filtros.orden" style="width: 100%; padding: 8px;">
        <option value="nombre">Nombre (A-Z)</option>
        <option value="precio">Precio</option>
      </select>
    </div>

    <button @click="limpiarFiltros" style="background: #dc3545; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px;">
      Limpiar Filtros
    </button>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import api from '../plugins/axios'

const props = defineProps({ filtros: Object })

const categorias = ref([])
let timeout = null

// Traer categorías para llenar el Select [cite: 403]
onMounted(async () => {
  const { data } = await api.get('/categorias')
  categorias.value = data.data
})

// Debounce para no saturar al servidor al escribir rápido [cite: 402, 409]
const onSearch = (e) => {
  clearTimeout(timeout)
  timeout = setTimeout(() => {
    props.filtros.busqueda = e.target.value
    props.filtros.pagina = 1 // Si buscas, te regresa a la pág 1
  }, 300)
}

const limpiarFiltros = () => {
  props.filtros.busqueda = ''
  props.filtros.categoria_id = ''
  props.filtros.precio_min = ''
  props.filtros.precio_max = ''
  props.filtros.orden = 'nombre'
  props.filtros.dir = 'asc'
  props.filtros.pagina = 1
}
</script>