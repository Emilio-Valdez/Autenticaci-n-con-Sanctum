<template>
  <div style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px;">
    
    <TransitionGroup name="toast">
      <div v-for="a in alertasStock" :key="'stock-'+a.producto_id" style="background: #dc3545; color: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
        ⚠️ <b>Stock bajo:</b> {{ a.nombre }} (Quedan {{ a.stock_actual }} unidades)
      </div>
    </TransitionGroup>

    <TransitionGroup name="toast">
      <div v-for="p in pedidosNuevos" :key="'pedido-'+p.id" style="background: #28a745; color: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
        🛒 <b>Nuevo pedido #{{ p.id }}</b> <br>
        De {{ p.cliente }} por ${{ p.total }}
      </div>
    </TransitionGroup>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import echo from '../plugins/echo'

const pedidosNuevos = ref([])
const alertasStock = ref([])

onMounted(() => {
  // Sintonizamos el canal privado
  echo.private('admin-panel')
    .listen('NuevoPedidoRecibido', (e) => {
      pedidosNuevos.value.unshift(e)
      // Auto-eliminar después de 10 segundos [cite: 838-839]
      setTimeout(() => pedidosNuevos.value.pop(), 10000)
    })
    .listen('StockBajoAlerta', (e) => {
      alertasStock.value.unshift(e)
    })
})

// Nos desconectamos educadamente al salir [cite: 844]
onUnmounted(() => echo.leave('admin-panel'))
</script>

<style>
/* Animaciones para el TransitionGroup */
.toast-enter-active, .toast-leave-active {
  transition: all 0.5s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(100px);
}
.toast-leave-to {
  opacity: 0;
  transform: translateY(30px);
}
</style>