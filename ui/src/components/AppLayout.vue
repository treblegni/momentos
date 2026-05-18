<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white border-b border-gray-200 px-4 py-3 flex items-center gap-4">
      <RouterLink to="/gallery" class="text-xl font-bold text-gray-900 mr-4">Momentos</RouterLink>
      <RouterLink to="/gallery" class="text-sm text-gray-600 hover:text-gray-900">Gallery</RouterLink>
      <RouterLink to="/albums" class="text-sm text-gray-600 hover:text-gray-900">Albums</RouterLink>
      <RouterLink to="/search" class="text-sm text-gray-600 hover:text-gray-900">Search</RouterLink>
      <div class="ml-auto flex items-center gap-3">
        <span class="text-sm text-gray-500">{{ auth.user?.email }}</span>
        <button class="text-sm text-gray-600 hover:text-gray-900" @click="logout">Sign out</button>
      </div>
    </nav>
    <main class="p-4 md:p-6">
      <slot />
    </main>
  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

async function logout() {
  await auth.logout()
  router.push('/login')
}
</script>
