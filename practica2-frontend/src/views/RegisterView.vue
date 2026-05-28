<template>
  <div style="padding: 20px;">
    <h2>Registro de VIPs</h2>
    <form @submit.prevent="handleRegister">
      <div><input v-model="name" type="text" placeholder="Nombre completo" required></div>
      <div><input v-model="email" type="email" placeholder="Correo" required></div>
      <div><input v-model="password" type="password" placeholder="Contraseña (Mín. 8)" required></div>
      <div><input v-model="password_confirmation" type="password" placeholder="Confirmar Contraseña" required></div>
      
      <button type="submit" style="margin-top: 10px;">Registrarme</button>
      <p v-if="error" style="color: red;">{{ error }}</p>
    </form>
    <p>¿Ya tienes cuenta? <router-link to="/login">Inicia sesión aquí</router-link></p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const error = ref('')

const auth = useAuthStore()
const router = useRouter()

const handleRegister = async () => {
  try {
    // Le mandamos todos los datos al guardia (Backend)
    await auth.register({ 
      name: name.value,
      email: email.value, 
      password: password.value,
      password_confirmation: password_confirmation.value
    })
    // Si nos da la pulsera, entramos directo al dashboard
    router.push('/dashboard')
  } catch (err) {
    error.value = 'Error al registrar. Verifica que tus contraseñas coincidan y tengan 8 letras.'
  }
}
</script>