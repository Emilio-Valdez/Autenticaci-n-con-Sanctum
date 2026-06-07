<template>
  <div style="display: flex; height: 100vh;">
    
    <aside style="width: 250px; background: #333; color: white; padding: 20px; display: flex; flex-direction: column;">
      <h2>Panel Admin</h2>
      
      <div v-if="auth.user" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #555;">
        <p style="margin: 0; font-size: 1.1rem; font-weight: bold;">{{ auth.user.name }}</p>
        <span style="font-size: 0.8rem; background: #555; padding: 2px 6px; border-radius: 4px; text-transform: uppercase;">
          Rol: {{ auth.user.rol || 'admin' }}
        </span>
      </div>

      <nav style="display: flex; flex-direction: column; gap: 15px; flex: 1;">
        <router-link to="/admin" style="color: white; text-decoration: none;">📊 Dashboard</router-link>
        <router-link to="/admin/productos" style="color: white; text-decoration: none;">📦 Gestión Productos</router-link>
      </nav>

      <button @click="handleLogout" style="margin-top: auto; background: #dc3545; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%;">
        Cerrar Sesión
      </button>
    </aside>

    <main style="flex: 1; padding: 20px; background: #f4f4f4; overflow-y: auto;">
      <router-view></router-view> 
    </main>

    <AdminNotificaciones />
    
  </div>
</template>

<script setup>
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'
// 1. Importamos el componente que escucha los WebSockets
import AdminNotificaciones from '../components/AdminNotificaciones.vue'

const auth = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>