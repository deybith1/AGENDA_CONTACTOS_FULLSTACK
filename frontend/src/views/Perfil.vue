<script setup>
import { onMounted, ref } from 'vue'
import http from '../services/http'
import { useAuthStore } from '../stores/auth'
const auth=useAuthStore(), usuario=ref(auth.usuario), error=ref(''), mensaje=ref(''), password=ref(''), foto=ref(null)
onMounted(async()=>{ try { const {data}=await http.get('/auth/perfil.php'); if(data.success) usuario.value=data.data } catch(e){error.value=e.response?.data?.message||e.message} })
function elegir(e){const f=e.target.files[0];if(f&&!['image/jpeg','image/png','image/webp'].includes(f.type)){error.value='Solo JPG, PNG o WEBP.';e.target.value='';return}foto.value=f||null}
async function guardar(){
  error.value='';mensaje.value=''
  const fd=new FormData();fd.append('nombre_de_usuario',usuario.value.nombre_de_usuario)
  if(password.value)fd.append('password',password.value);if(foto.value)fd.append('foto',foto.value)
  try{const {data}=await http.post('/auth/editar.php',fd);if(!data.success)throw new Error(data.message);usuario.value=data.data;auth.usuario=data.data;localStorage.setItem('agenda_usuario',JSON.stringify(data.data));mensaje.value=data.message;password.value='';foto.value=null}
  catch(e){error.value=e.response?.data?.message||e.message}
}
</script>
<template>
  <section class="panel narrow"><h1>Mi perfil</h1><img v-if="usuario?.foto" class="avatar" :src="usuario.foto" alt="Foto de perfil" />
    <form @submit.prevent="guardar"><label>Nombre de usuario<input v-model="usuario.nombre_de_usuario" required maxlength="50" /></label>
    <label>Nueva contraseña (opcional)<input v-model="password" type="password" minlength="6" /></label>
    <label>Cambiar fotografía<input type="file" accept="image/jpeg,image/png,image/webp" @change="elegir" /></label>
    <p v-if="error" class="error">{{error}}</p><p v-if="mensaje" class="success">{{mensaje}}</p><button class="primary">Guardar cambios</button></form>
  </section>
</template>
