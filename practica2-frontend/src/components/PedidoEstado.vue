<template>
  <div style="padding: 20px; border-radius: 8px; text-align: center; margin-top: 20px;" 
       :style="{ background: emailListo ? '#d4edda' : '#fff3cd', color: emailListo ? '#155724' : '#856404', border: '1px solid ' + (emailListo ? '#c3e6cb' : '#ffeeba') }">
    
    <div v-if="!emailListo" class="estado procesando">
      <h3>⏳ Procesando tu pedido...</h3>
      <p>Estamos confirmando tus datos y enviando el correo. Por favor espera.</p>
    </div>
    
    <div v-else class="estado listo">
      <h3>✅ ¡Pedido confirmado!</h3>
      <p>Revisa la bandeja de entrada de tu correo.</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import api from '../plugins/axios'

const props = defineProps(['pedidoId'])
const emailListo = ref(false)
let intervalo = null

// Polling: Le preguntamos a Laravel cada 3 segundos el estado del email
onMounted(() => {
  intervalo = setInterval(async () => {
    try {
      const { data } = await api.get(`/pedidos/${props.pedidoId}`)
      
      // Si el backend ya llenó la fecha, detenemos el reloj
      if (data.email_enviado_at) {
        emailListo.value = true
        clearInterval(intervalo)
      }
    } catch (error) {
      console.error(error)
    }
  }, 3000)
})

onUnmounted(() => clearInterval(intervalo))
</script>