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
    // NUEVA RUTA: El carrito de compras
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


router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  if (auth.token && !auth.user) {
    try {
  
      await auth.fetchUser()
    } catch (error) {
  
      auth.token = null
      localStorage.removeItem('token')
    }
  }


  if (to.meta.requiresAuth && !auth.isAuthenticated) {
 
    return next({ path: '/login', query: { redirect: to.fullPath } })
  }


  if (to.meta.requiresAdmin && auth.user?.rol !== 'admin') {
    alert('Acceso denegado: Área exclusiva para administradores.')
    return next('/catalogo') 
  }


  next()
})

export default router