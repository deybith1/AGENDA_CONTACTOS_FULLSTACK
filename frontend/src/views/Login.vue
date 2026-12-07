<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
const auth = useAuthStore(), router = useRouter()
const nombre_de_usuario = ref(''), password = ref(''), error = ref(''), cargando = ref(false)
async function entrar() {
  error.value = ''
  if (!nombre_de_usuario.value.trim() || !password.value) { error.value = 'Completa usuario y contraseña.'; return }
  cargando.value = true
  try { await auth.login({ nombre_de_usuario: nombre_de_usuario.value, password: password.value }); router.push('/contactos') }
  catch (e) { error.value = e.response?.data?.message || e.message || 'No se pudo iniciar sesión.' }
  finally { cargando.value = false }
}
</script>
<template>
  <section class="panel narrow">
    <h1>Iniciar sesión</h1>
    <p class="muted">Ingresa a tu agenda personal.</p>
    <form @submit.prevent="entrar">
      <label>Nombre de usuario<input v-model="nombre_de_usuario" maxlength="50" required /></label>
      <label>Contraseña<input v-model="password" type="password" required /></label>
      <p v-if="error" class="error">{{ error }}</p>
      <button class="primary" :disabled="cargando">{{ cargando ? 'Ingresando...' : 'Entrar' }}</button>
    </form>
    <p>¿No tienes cuenta? <RouterLink to="/registro">Regístrate</RouterLink></p>
  </section>
</template>
