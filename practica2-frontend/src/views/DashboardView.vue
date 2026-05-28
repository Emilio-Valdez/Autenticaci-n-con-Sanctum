<template>
  <div style="padding: 20px;">
    <h2>Bienvenido a la Zona VIP</h2>
    <p v-if="auth.user">Hola, {{ auth.user.name }} ({{ auth.user.email }})</p>
    <button @click="handleLogout" style="background: red; color: white;">Cerrar Sesión</button>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

onMounted(() => {
  auth.fetchUser() // Recupera el nombre al cargar
})

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>