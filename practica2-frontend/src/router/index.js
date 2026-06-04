import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  // Rutas Públicas
  { 
    path: '/', 
    name: 'home', 
    component: () => import('../views/HomeView.vue') 
  },
  { 
    path: '/catalogo', 
    name: 'catalogo', 
    component: () => import('../views/CatalogoView.vue') 
  },
  { 
    path: '/catalogo/:id', 
    name: 'producto-detalle', 
    component: () => import('../views/ProductoDetalle.vue'),
    props: true // Esto permite que Vue pase el "id" de la URL directo al archivo
  },
  { 
    // RUTA: El carrito de compras
    path: '/carrito', 
    name: 'carrito', 
    component: () => import('../views/CartView.vue') 
  },
  { 
    path: '/login', 
    name: 'login', 
    component: () => import('../views/LoginView.vue') 
  },
  { 
    path: '/register', 
    name: 'register', 
    component: () => import('../views/RegisterView.vue') 
  },
  
  // Rutas Privadas (Con Layout anidado y validación de ROL)
  { 
    path: '/admin', 
    component: () => import('../layouts/AdminLayout.vue'),
    // requiresAdmin ahora indica que se necesita un rol con privilegios (admin o editor)
    meta: { requiresAuth: true, requiresAdmin: true }, 
    children: [
      { path: '', name: 'admin-dashboard', component: () => import('../views/admin/DashboardView.vue') },
      { path: 'productos', name: 'admin-productos', component: () => import('../views/admin/ProductosView.vue') }
    ]
  },

  // Ruta 404 (Catch-all)
  { 
    path: '/:pathMatch(.*)*', 
    name: 'NotFound', 
    component: () => import('../views/NotFound.vue') 
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

// GUARDIA DE SEGURIDAD GLOBAL
router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  // 1. Recuperar datos del usuario si tiene la pulsera pero Vue recién cargó
  if (auth.token && !auth.user) {
    try {
      await auth.fetchUser()
    } catch (error) {
      auth.token = null
      localStorage.removeItem('token')
    }
  }

  // 2. Filtro General: Si la ruta es privada y no tiene sesión...
  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return next({ path: '/login', query: { redirect: to.fullPath } })
  }

  // 3. Filtro de Roles: Permitir acceso SOLO a Admin y Editor
  if (to.meta.requiresAdmin && auth.user?.rol !== 'admin' && auth.user?.rol !== 'editor') {
    alert('Acceso denegado: Área exclusiva para personal autorizado.')
    return next('/catalogo') 
  }

  // Si pasó todas las pruebas de seguridad, lo dejamos continuar
  next()
})

export default router