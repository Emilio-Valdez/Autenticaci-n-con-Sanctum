<template>
  <div style="display: flex; height: 100vh;">
    <aside style="width: 250px; background: #333; color: white; padding: 20px;">
      <h2>Panel Admin</h2>
      <p v-if="auth.user">Usuario: {{ auth.user.name }}</p>
      <nav style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
        <router-link to="/admin" style="color: white;">Dashboard</router-link>
        <router-link to="/admin/productos" style="color: white;">Gestión Productos</router-link>
      </nav>
      <button @click="handleLogout" style="margin-top: 20px; background: red; color: white;">Cerrar Sesión</button>
    </aside>

    <main style="flex: 1; padding: 20px; background: #f4f4f4;">
      <router-view></router-view> 
    </main>
  </div>
</template>

<script setup>
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>