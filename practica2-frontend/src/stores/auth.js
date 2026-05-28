import { defineStore } from 'pinia'
import api from '../plugins/axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
  },
  actions: {
    async login(credentials) {
      const { data } = await api.post('/login', credentials)
      this.token = data.token
      this.user = data.user
      localStorage.setItem('token', data.token) // Guarda la pulsera en el navegador
    },
    async register(dataForm) {
      const { data } = await api.post('/register', dataForm)
      this.token = data.token
      this.user = data.user
      localStorage.setItem('token', data.token)
    },
    async logout() {
      await api.post('/logout')
      this.token = null
      this.user = null
      localStorage.removeItem('token') // Tira la pulsera
    },
    async fetchUser() {
      if (this.token) {
        const { data } = await api.get('/me')
        this.user = data
      }
    }
  }
})