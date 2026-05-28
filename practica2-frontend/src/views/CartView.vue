<template>
  <div style="padding: 20px;">
    <h1>Mi Carrito de Compras</h1>

    <div v-if="carrito.items.length === 0">
      <p>Tu carrito está vacío.</p>
      <router-link to="/catalogo">Ir al Catálogo</router-link>
    </div>

    <div v-else>
      <table style="width: 100%; text-align: left; margin-bottom: 20px;">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Precio Unitario</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in carrito.items" :key="item.id">
            <td>{{ item.nombre }}</td>
            <td>${{ item.precio }}</td>
            <td>
              <button @click="carrito.cambiarCantidad(item.id, item.cantidad - 1)">-</button>
              <span style="margin: 0 10px;">{{ item.cantidad }}</span>
              <button @click="carrito.cambiarCantidad(item.id, item.cantidad + 1)">+</button>
            </td>
            <td>${{ item.precio * item.cantidad }}</td>
            <td>
              <button @click="carrito.quitar(item.id)" style="background: red; color: white;">Eliminar</button>
            </td>
          </tr>
        </tbody>
      </table>

      <h2>Total General: ${{ carrito.totalPrecio }}</h2>

      <div style="display: flex; gap: 10px; margin-top: 20px;">
        <button @click="handleVaciar" style="background: gray; color: white; padding: 10px;">Vaciar Carrito</button>
        <button @click="handleFinalizar" style="background: green; color: white; padding: 10px;">Finalizar Compra</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useCarritoStore } from '../stores/carrito'
import { useRouter } from 'vue-router'

const carrito = useCarritoStore()
const router = useRouter()

const handleVaciar = () => {
  if (confirm('¿Estás seguro de que deseas vaciar todo el carrito?')) {
    carrito.vaciar()
  }
}

const handleFinalizar = () => {
  alert('¡Compra finalizada con éxito! Total pagado: $' + carrito.totalPrecio)
  carrito.vaciar()
  router.push('/catalogo')
}
</script>