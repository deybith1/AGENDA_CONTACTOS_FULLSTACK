<script setup>
import { onMounted, ref } from 'vue'
import http from '../services/http'
const contactos = ref([]), error = ref(''), cargando = ref(true), filtro = ref('')
async function cargar() {
  cargando.value = true; error.value = ''
  try { const { data } = await http.get('/contactos/listar.php'); if (!data.success) throw new Error(data.message); contactos.value = data.data }
  catch (e) { error.value = e.response?.data?.message || e.message }
  finally { cargando.value = false }
}
async function eliminar(id) {
  if (!confirm('¿Seguro que deseas eliminar este contacto?')) return
  try { const { data } = await http.post('/contactos/eliminar.php', { id }); if (!data.success) throw new Error(data.message); await cargar() }
  catch (e) { error.value = e.response?.data?.message || e.message }
}
const filtrados = () => contactos.value.filter(c => `${c.nombre} ${c.apellido || ''} ${c.telefono}`.toLowerCase().includes(filtro.value.toLowerCase()))
onMounted(cargar)
</script>
<template>
  <section>
    <div class="heading"><div><h1>Mis contactos</h1><p class="muted">Administra tu información personal.</p></div><RouterLink class="button primary" to="/contactos/nuevo">+ Nuevo contacto</RouterLink></div>
    <input v-model="filtro" class="search" placeholder="Buscar por nombre o teléfono..." />
    <p v-if="error" class="error">{{ error }}</p><p v-if="cargando">Cargando contactos...</p>
    <div v-else-if="!filtrados().length" class="panel empty">No hay contactos para mostrar. Agrega el primero.</div>
    <div v-else class="contact-grid">
      <article v-for="c in filtrados()" :key="c.id" class="panel contact">
        <img :src="c.foto" alt="Foto del contacto" />
        <div class="contact-info"><h3>{{ c.nombre }} {{ c.apellido }}</h3><p>{{ c.telefono }}</p><p>{{ c.email }}</p>
          <div class="actions"><RouterLink :to="`/contactos/${c.id}/editar`">Editar</RouterLink><button class="danger-text" @click="eliminar(c.id)">Eliminar</button></div>
        </div>
      </article>
    </div>
  </section>
</template>
