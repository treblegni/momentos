<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Momentos</h1>
        <p class="mt-2 text-gray-500">Sign in with a magic link</p>
      </div>

      <div v-if="!sent" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <form @submit.prevent="submit">
          <label class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
          <input
            v-model="email"
            type="email"
            required
            placeholder="you@example.com"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
          <button
            type="submit"
            :disabled="loading"
            class="mt-4 w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-sm font-medium rounded-lg py-2 transition-colors"
          >
            {{ loading ? 'Sending…' : 'Send magic link' }}
          </button>
          <p v-if="error" class="mt-3 text-sm text-red-600">{{ error }}</p>
        </form>
      </div>

      <div v-else class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 text-center">
        <p class="text-gray-700">Check your inbox — we sent a magic link to <strong>{{ email }}</strong>.</p>
        <button class="mt-4 text-sm text-indigo-600 hover:underline" @click="sent = false">Try a different email</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const email = ref('')
const loading = ref(false)
const sent = ref(false)
const error = ref('')

async function submit() {
  loading.value = true
  error.value = ''
  try {
    await auth.requestMagicLink(email.value)
    sent.value = true
  } catch (e: unknown) {
    error.value = (e as Error).message ?? 'Something went wrong'
  } finally {
    loading.value = false
  }
}
</script>
