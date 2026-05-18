<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4">
    <div v-if="loading" class="text-gray-400">Loading…</div>
    <div v-else-if="error" class="text-center">
      <p class="text-gray-600">{{ error }}</p>
    </div>
    <div v-else-if="data" class="w-full max-w-2xl">
      <div class="text-center mb-4">
        <h1 class="text-2xl font-bold text-gray-900">Momentos</h1>
        <p class="text-gray-500 text-sm mt-1">Shared photo</p>
      </div>
      <!-- Single image -->
      <template v-if="data.type === 'image'">
        <img :src="(data.item as ShareImage).url" :alt="(data.item as ShareImage).original_filename" class="w-full rounded-xl object-contain max-h-[70vh] bg-gray-100" />
        <p class="mt-3 text-center text-gray-700 text-sm">{{ (data.item as ShareImage).original_filename }}</p>
        <p v-if="(data.item as ShareImage).description" class="mt-1 text-center text-gray-500 text-sm">{{ (data.item as ShareImage).description }}</p>
      </template>
      <!-- Album -->
      <template v-else>
        <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ (data.item as ShareAlbum).name }}</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
          <div v-for="img in (data.item as ShareAlbum).images" :key="img.id" class="aspect-square bg-gray-100 rounded-lg overflow-hidden">
            <img :src="img.thumbnail_url" :alt="img.original_filename" class="w-full h-full object-cover" />
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/api/client'

interface ShareImage { url: string; original_filename: string; description?: string }
interface ShareAlbum { name: string; images: { id: number; thumbnail_url: string; original_filename: string }[] }

const route = useRoute()
const loading = ref(true)
const error = ref('')
const data = ref<{ type: string; item: ShareImage | ShareAlbum } | null>(null)

onMounted(async () => {
  try {
    data.value = await api.get(`/api/s/${route.params.token}`)
  } catch {
    error.value = 'This share link is invalid or has expired.'
  } finally {
    loading.value = false
  }
})
</script>
