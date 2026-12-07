<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { getApiUrl } from '../config/api'
const router = useRouter()
const usuario = ref(''), password = ref(''), foto = ref(null), error = ref(''), mensaje = ref('')
async function registrar() {
  error.value = ''; mensaje.value = ''
  if (usuario.value.trim().length < 3 || password.value.length < 6) { error.value = 'Usa un usuario de al menos 3 caracteres y contraseña de 6.'; return }
  const fd = new FormData()
  fd.append('nombre_de_usuario', usuario.value.trim()); fd.append('password', password.value)
  if (foto.value) fd.append('foto', foto.value)
  try {
    const url = await getApiUrl()
    const r = await fetch(`${url}/auth/registrar.php`, { method: 'POST', body: fd })
    const d = await r.json()
    if (!d.success) throw new Error(d.message)
    mensaje.value = d.message
    setTimeout(() => router.push('/login'), 900)
  } catch (e) { error.value = e.message }
}
function elegir(e) {
  const f = e.target.files[0]
  if (f && !['image/jpeg','image/png','image/webp'].includes(f.type)) { error.value = 'Solo JPG, PNG o WEBP.'; e.target.value=''; return }
  foto.value = f || null
}
</script>
<template>
  <section class="panel narrow">
    <h1>Crear cuenta</h1>
    <form @submit.prevent="registrar">
      <label>Nombre de usuario<input v-model="usuario" maxlength="50" required /></label>
      <label>Contraseña (mínimo 6 caracteres)<input v-model="password" type="password" minlength="6" required /></label>
      <label>Foto de perfil (opcional)<input type="file" accept="image/jpeg,image/png,image/webp" @change="elegir" /></label>
      <p v-if="error" class="error">{{ error }}</p><p v-if="mensaje" class="success">{{ mensaje }}</p>
      <button class="primary">Registrarme</button>
    </form>
    <p>¿Ya tienes cuenta? <RouterLink to="/login">Inicia sesión</RouterLink></p>
  </section>
</template>
