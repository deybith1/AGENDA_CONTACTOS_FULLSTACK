import { createRouter, createWebHashHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import Login from '../views/Login.vue'
import Registro from '../views/Registro.vue'
import Contactos from '../views/Contactos.vue'
import ContactoForm from '../views/ContactoForm.vue'
import Perfil from '../views/Perfil.vue'

const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: '/', redirect: '/contactos' },
    { path: '/login', component: Login },
    { path: '/registro', component: Registro },
    { path: '/contactos', component: Contactos, meta: { auth: true } },
    { path: '/contactos/nuevo', component: ContactoForm, meta: { auth: true } },
    { path: '/contactos/:id/editar', component: ContactoForm, meta: { auth: true } },
    { path: '/perfil', component: Perfil, meta: { auth: true } }
  ]
})
router.beforeEach(to => {
  const auth = useAuthStore()
  if (to.meta.auth && !auth.autenticado) return '/login'
  if ((to.path === '/login' || to.path === '/registro') && auth.autenticado) return '/contactos'
})
export default router
