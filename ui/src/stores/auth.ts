import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { api } from '@/api/client'

export interface User {
  id: number
  email: string
  name: string | null
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const checked = ref(false)

  const isAuthenticated = computed(() => !!user.value)

  async function fetchUser() {
    try {
      user.value = await api.get<User>('/api/auth/user')
    } catch {
      user.value = null
    } finally {
      checked.value = true
    }
  }

  async function requestMagicLink(email: string) {
    await fetch('/sanctum/csrf-cookie', { credentials: 'include' })
    await api.post('/api/auth/magic-link', { email })
  }

  async function logout() {
    await api.post('/api/auth/logout')
    user.value = null
    checked.value = false
  }

  return { user, checked, isAuthenticated, fetchUser, requestMagicLink, logout }
})
