<template>
  <div>
    <nav style="display: flex; justify-content: space-between; padding: 15px; background: #eee; border-bottom: 2px solid #ccc;">
      <div style="display: flex; gap: 15px;">
        <router-link to="/">Inicio</router-link>
        <router-link to="/catalogo">Catálogo</router-link>
      </div>
      <CartIcon />
    </nav>

    <router-view></router-view>
  </div>
</template>

<script setup>
import CartIcon from './components/CartIcon.vue'
import { useCarritoStore } from './stores/carrito'

// Activamos la persistencia en LocalStorage
const carrito = useCarritoStore()
carrito.$subscribe((mutation, state) => {
  localStorage.setItem('carrito', JSON.stringify(state.items))
})
</script>