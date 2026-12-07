<script setup>
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import http from '../services/http'
const route = useRoute(), router = useRouter(), editando = Boolean(route.params.id)
const form = ref({ nombre:'', apellido:'', telefono:'', email:'', direccion:'', notas:'' })
const foto = ref(null), fotoActual = ref(''), error = ref(''), cargando = ref(false)
onMounted(async () => {
  if (!editando) return
  try { const { data } = await http.get(`/contactos/detalle.php?id=${route.params.id}`); if (!data.success) throw new Error(data.message); form.value = data.data; fotoActual.value = data.data.foto }
  catch (e) { error.value = e.response?.data?.message || e.message }
})
function elegir(e) {
  const f=e.target.files[0]
  if (f && !['image/jpeg','image/png','image/webp'].includes(f.type)) { error.value='Solo JPG, PNG o WEBP.'; e.target.value=''; return }
  foto.value=f || null
}
async function guardar() {
  error.value=''
  if (!form.value.nombre.trim() || !form.value.telefono.trim()) { error.value='Nombre y teléfono son obligatorios.'; return }
  if (!editando && !foto.value) { error.value='La foto es obligatoria al crear un contacto.'; return }
  const fd=new FormData()
  Object.entries(form.value).forEach(([k,v]) => { if (v !== null && v !== undefined) fd.append(k,v) })
  if (editando) fd.append('id', route.params.id)
  if (foto.value) fd.append('foto',foto.value)
  cargando.value=true
  try {
    const { data } = await http.post(editando?'/contactos/actualizar.php':'/contactos/crear.php',fd)
    if (!data.success) throw new Error(data.message)
    router.push('/contactos')
  } catch(e) { error.value=e.response?.data?.message || e.message }
  finally { cargando.value=false }
}
</script>
<template>
  <section class="panel form-panel">
    <h1>{{ editando ? 'Editar contacto' : 'Nuevo contacto' }}</h1>
    <form @submit.prevent="guardar" class="form-grid">
      <label>Nombre *<input v-model="form.nombre" maxlength="100" required /></label>
      <label>Apellido<input v-model="form.apellido" maxlength="100" /></label>
      <label>Teléfono *<input v-model="form.telefono" maxlength="20" required /></label>
      <label>Correo electrónico<input v-model="form.email" type="email" maxlength="120" /></label>
      <label class="wide">Dirección<input v-model="form.direccion" maxlength="255" /></label>
      <label class="wide">Notas<textarea v-model="form.notas" rows="3"></textarea></label>
      <label class="wide">Fotografía {{ editando ? '(opcional)' : '*' }}<input type="file" accept="image/jpeg,image/png,image/webp" @change="elegir" /></label>
      <img v-if="fotoActual && !foto" class="preview" :src="fotoActual" alt="Foto actual" />
      <p v-if="error" class="error wide">{{ error }}</p>
      <div class="wide actions"><button class="primary" :disabled="cargando">{{ cargando?'Guardando...':'Guardar' }}</button><RouterLink to="/contactos">Cancelar</RouterLink></div>
    </form>
  </section>
</template>
