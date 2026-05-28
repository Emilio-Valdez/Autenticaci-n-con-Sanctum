<template>
  <div style="padding: 20px;">
    <h2>Iniciar Sesión</h2>
    <form @submit.prevent="handleLogin">
      <div><input v-model="email" type="email" placeholder="Correo" required></div>
      <div><input v-model="password" type="password" placeholder="Contraseña" required></div>
      <button type="submit">Entrar</button>
      <p v-if="error" style="color: red;">{{ error }}</p>
    </form>
    <p>¿No tienes cuenta? <router-link to="/register">Regístrate</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const email = ref('')
const password = ref('')
const error = ref('')
const auth = useAuthStore()
const router = useRouter()

const handleLogin = async () => {
  try {
    await auth.login({ email: email.value, password: password.value })
    router.push('/dashboard')
  } catch (err) {
    error.value = 'Credenciales incorrectas' // Requisito de la rúbrica [cite: 1626]
  }
}
</script>