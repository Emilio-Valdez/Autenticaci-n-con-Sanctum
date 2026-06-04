import { useAuthStore } from '../stores/auth'

export const vCan = {
  mounted(el, binding) {
    const auth = useAuthStore()
    const permiso = binding.value
    
    // Si el permiso es falso, desaparecemos el elemento del HTML
    if (!auth.permisos[permiso]) {
      el.style.display = 'none'
    }
  }
}