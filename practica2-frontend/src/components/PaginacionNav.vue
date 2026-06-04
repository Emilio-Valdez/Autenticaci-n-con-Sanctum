<template>
  <div v-if="meta && meta.last_page > 1" style="display: flex; justify-content: center; gap: 10px; margin-top: 20px; align-items: center;">
    <button @click="$emit('cambio-pagina', 1)" :disabled="meta.current_page === 1" style="padding: 5px 10px;">Primera</button>
    <button @click="$emit('cambio-pagina', meta.current_page - 1)" :disabled="meta.current_page === 1" style="padding: 5px 10px;">Anterior</button>
    
    <span style="font-weight: bold;">Página {{ meta.current_page }} de {{ meta.last_page }} (Total: {{ meta.total }})</span>
    
    <button @click="$emit('cambio-pagina', meta.current_page + 1)" :disabled="meta.current_page === meta.last_page" style="padding: 5px 10px;">Siguiente</button>
    <button @click="$emit('cambio-pagina', meta.last_page)" :disabled="meta.current_page === meta.last_page" style="padding: 5px 10px;">Última</button>
  </div>
</template>

<script setup>
defineProps({
  meta: Object
})
defineEmits(['cambio-pagina'])
</script>