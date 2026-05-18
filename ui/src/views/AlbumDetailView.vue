<template>
  <AppLayout>
    <div v-if="loading" class="text-center py-12 text-gray-400">Loading…</div>
    <template v-else-if="album">
      <div class="flex items-center gap-3 mb-6">
        <RouterLink to="/albums" class="text-gray-400 hover:text-gray-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </RouterLink>
        <div>
          <h2 class="text-xl font-semibold text-gray-900">{{ album.name }}</h2>
          <p v-if="album.description" class="text-sm text-gray-500">{{ album.description }}</p>
        </div>
        <button class="ml-auto text-sm text-red-500 hover:text-red-700" @click="deleteAlbum">Delete album</button>
      </div>

      <div v-if="!images.length" class="text-center py-12 text-gray-400">No photos in this album.</div>
      <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
        <ImageCard
          v-for="img in images"
          :key="img.id"
          :image="img"
          @preview="lightboxImage = $event"
          @toggle-favorite="toggleFav"
        />
      </div>
    </template>

    <Lightbox :image="lightboxImage" @close="lightboxImage = null" />
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import ImageCard from '@/components/ImageCard.vue'
import Lightbox from '@/components/Lightbox.vue'
import { api } from '@/api/client'
import { useAlbumsStore, type Album } from '@/stores/albums'
import { useImagesStore, type Image } from '@/stores/images'

const route = useRoute()
const router = useRouter()
const albumsStore = useAlbumsStore()
const imagesStore = useImagesStore()
const album = ref<Album | null>(null)
const images = ref<Image[]>([])
const loading = ref(true)
const lightboxImage = ref<Image | null>(null)

async function load() {
  loading.value = true
  try {
    const data = await api.get<Album & { images: Image[] }>(`/api/albums/${route.params.id}`)
    album.value = data
    images.value = data.images ?? []
  } finally {
    loading.value = false
  }
}

async function toggleFav(img: Image) {
  await imagesStore.updateImage(img.id, { is_favorite: !img.is_favorite })
  const idx = images.value.findIndex((i) => i.id === img.id)
  if (idx !== -1) images.value[idx] = { ...images.value[idx], is_favorite: !img.is_favorite }
}

async function deleteAlbum() {
  if (!album.value || !confirm(`Delete "${album.value.name}"?`)) return
  await albumsStore.deleteAlbum(album.value.id)
  router.push('/albums')
}

onMounted(load)
</script>
