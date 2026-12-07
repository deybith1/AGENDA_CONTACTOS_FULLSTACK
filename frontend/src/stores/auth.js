import { defineStore } from 'pinia'
import http from '../services/http'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem('agenda_token') || '',
    usuario: JSON.parse(localStorage.getItem('agenda_usuario') || 'null')
  }),
  getters: { autenticado: state => Boolean(state.token) },
  actions: {
    guardarSesion(token, usuario) {
      this.token = token
      this.usuario = usuario
      localStorage.setItem('agenda_token', token)
      localStorage.setItem('agenda_usuario', JSON.stringify(usuario))
    },
    async login(datos) {
      const { data } = await http.post('/auth/login.php', datos)
      if (!data.success) throw new Error(data.message)
      this.guardarSesion(data.token, data.usuario)
      return data
    },
    async logout() {
      try { await http.post('/auth/logout.php', {}) } finally {
        this.token = ''
        this.usuario = null
        localStorage.removeItem('agenda_token')
        localStorage.removeItem('agenda_usuario')
      }
    }
  }
})
