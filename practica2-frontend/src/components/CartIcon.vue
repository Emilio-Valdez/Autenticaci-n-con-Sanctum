<template>
  <router-link to="/carrito" style="text-decoration: none; color: black; font-weight: bold;">
    🛒 Carrito
    <span v-if="carrito.totalItems > 0" style="background: red; color: white; border-radius: 50%; padding: 2px 8px; margin-left: 5px;">
      {{ carrito.totalItems }}
    </span>
  </router-link>
</template>

<script setup>
import { useCarritoStore } from '../stores/carrito'
const carrito = useCarritoStore()
</script>