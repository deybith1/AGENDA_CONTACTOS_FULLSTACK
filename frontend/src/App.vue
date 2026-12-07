<script setup>
import { useAuthStore } from './stores/auth'
const auth = useAuthStore()
</script>

<template>
  <header class="topbar">
    <RouterLink to="/contactos" class="brand">📒 Mi Agenda</RouterLink>
    <nav>
      <RouterLink v-if="auth.autenticado" to="/contactos">Contactos</RouterLink>
      <RouterLink v-if="auth.autenticado" to="/perfil">Mi perfil</RouterLink>
      <RouterLink v-if="!auth.autenticado" to="/login">Ingresar</RouterLink>
      <button v-if="auth.autenticado" class="link-button" @click="auth.logout().then(() => $router.push('/login'))">Salir</button>
    </nav>
  </header>
  <main class="container"><RouterView /></main>
</template>
