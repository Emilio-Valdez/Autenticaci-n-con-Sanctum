import { defineStore } from 'pinia'

export const useCarritoStore = defineStore('carrito', {
  // 1. El Estado (Lo que hay en la canasta, leyendo de la memoria)
  state: () => ({
    items: JSON.parse(localStorage.getItem('carrito') || '[]')
  }),
  
  // 2. Getters (Matemáticas automáticas)
  getters: {
    totalItems: (state) => state.items.reduce((total, item) => total + item.cantidad, 0),
    totalPrecio: (state) => state.items.reduce((total, item) => total + (item.precio * item.cantidad), 0),
    cantidadDeProducto: (state) => (id) => state.items.find(item => item.id === id)?.cantidad || 0,
  },
  
  // 3. Acciones (Lo que podemos hacer con la canasta)
  actions: {
    agregar(producto) {
      const itemExistente = this.items.find(item => item.id === producto.id)
      if (itemExistente) {
        itemExistente.cantidad++ // Si ya existe, suma 1
      } else {
        this.items.push({ ...producto, cantidad: 1 }) // Si es nuevo, lo mete con cantidad 1
      }
    },
    quitar(id) {
      this.items = this.items.filter(item => item.id !== id)
    },
    cambiarCantidad(id, nuevaCantidad) {
      const item = this.items.find(item => item.id === id)
      if (item) {
        item.cantidad = nuevaCantidad
        if (item.cantidad <= 0) {
          this.quitar(id) // Si llega a 0, lo elimina
        }
      }
    },
    vaciar() {
      this.items = []
    }
  }
})