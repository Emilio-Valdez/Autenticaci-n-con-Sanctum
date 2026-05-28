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
  
  // Rutas Privadas (Con Layout anidado)
  { 
    path: '/admin', 
    component: () => import('../layouts/AdminLayout.vue'),
    meta: { requiresAuth: true }, // Letrero de "Zona VIP"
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

// El guardia de seguridad avanzado
router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  // Si tiene pulsera (token) pero no sabemos su nombre, pregúntaselo a la cocina
  if (auth.token && !auth.user) {
    await auth.fetchUser()
  }

  // Si va a una zona VIP y no tiene pulsera...
  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    // Lo mandamos al login, pero guardamos a dónde quería ir (redirect)
    next({ path: '/login', query: { redirect: to.fullPath } })
  } else {
    next()
  }
})

export default router