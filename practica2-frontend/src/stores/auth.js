import { defineStore } from 'pinia'
import api from '../plugins/axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    // Agregamos el estado de los permisos por defecto [cite: 497, 498]
    permisos: { crear: false, editar: false, eliminar: false }
  }),
  
  getters: {
    isAuthenticated: (state) => !!state.token,
  },
  
  actions: {
    async login(credentials) {
      const { data } = await api.post('/login', credentials)
      this.token = data.token
      localStorage.setItem('token', data.token) // Guarda la pulsera en el navegador
      
      // Magia pura: Inmediatamente después de entrar, buscamos tus permisos actualizados
      await this.fetchUser()
    },
    
    async register(dataForm) {
      const { data } = await api.post('/register', dataForm)
      this.token = data.token
      localStorage.setItem('token', data.token)
      
      // Igual aquí, si te registras, obtenemos tus permisos (que por defecto serán de 'cliente')
      await this.fetchUser()
    },
    
    async logout() {
      try {
        await api.post('/logout')
      } catch (error) {
        console.error("Error al cerrar sesión:", error)
      } finally {
        this.token = null
        this.user = null
        // IMPORTANTE: Reseteamos los permisos para que no se queden guardados los del usuario anterior
        this.permisos = { crear: false, editar: false, eliminar: false }
        localStorage.removeItem('token') // Tira la pulsera
      }
    },
    
    async fetchUser() {
      if (this.token) {
        try {
          // CORRECCIÓN: El endpoint en tu api.php es '/user', no '/me'
          const { data } = await api.get('/user') 
          this.user = data
          
          // Guardamos los permisos que calculó el backend con la Policy [cite: 499]
          if (data.permisos) {
            this.permisos = data.permisos
          }
        } catch (error) {
          console.error("Error al cargar el usuario:", error)
          this.token = null
          localStorage.removeItem('token')
        }
      }
    }
  }
})