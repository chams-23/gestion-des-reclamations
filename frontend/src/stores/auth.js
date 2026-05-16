import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../services/api'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token') || '')
  const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))

  const isAuthenticated = computed(() => Boolean(token.value))

  function persist() {
    if (token.value) localStorage.setItem('token', token.value)
    else localStorage.removeItem('token')
    if (user.value) localStorage.setItem('user', JSON.stringify(user.value))
    else localStorage.removeItem('user')
  }

  async function login(email, password) {
    const { data } = await api.post('/auth/login', { email, password })
    token.value = data.token
    user.value = data.user
    persist()
    return data
  }

  async function logout() {
    try {
      await api.post('/auth/logout')
    } catch {
      // ignore network errors on logout
    }
    token.value = ''
    user.value = null
    persist()
  }

  async function fetchMe() {
    if (!token.value) return null
    const { data } = await api.get('/auth/me')
    user.value = data.data ?? data
    persist()
    return user.value
  }

  function hasRole(...roles) {
    if (!user.value?.role) return false
    return roles.some((r) => user.value.role === r)
  }

  return { token, user, isAuthenticated, login, logout, fetchMe, hasRole, persist }
})
