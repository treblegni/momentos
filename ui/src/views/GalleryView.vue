<template>
  <AppLayout>
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-xl font-semibold text-gray-900">Gallery</h2>
      <div class="flex items-center gap-3">
        <label class="flex items-center gap-1.5 text-sm text-gray-600 cursor-pointer">
          <input v-model="favoritesOnly" type="checkbox" class="rounded" /> Favorites only
        </label>
      </div>
    </div>

    <UploadDropzone class="mb-6" @uploaded="refresh" />

    <div v-if="store.loading" class="text-center py-12 text-gray-400">Loading…</div>
    <div v-else-if="!store.images.length" class="text-center py-12 text-gray-400">No photos yet. Upload some!</div>
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
      <ImageCard
        v-for="img in store.images"
        :key="img.id"
        :image="img"
        @preview="lightboxImage = $event"
        @toggle-favorite="toggleFav"
      />
    </div>

    <div v-if="store.lastPage > 1" class="flex justify-center gap-2 mt-6">
      <button
        v-for="p in store.lastPage"
        :key="p"
        class="px-3 py-1 rounded text-sm"
        :class="p === store.currentPage ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border'"
        @click="goTo(p)"
      >{{ p }}</button>
    </div>

    <Lightbox :image="lightboxImage" @close="lightboxImage = null" />
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import ImageCard from '@/components/ImageCard.vue'
import UploadDropzone from '@/components/UploadDropzone.vue'
import Lightbox from '@/components/Lightbox.vue'
import { useImagesStore, type Image } from '@/stores/images'

const store = useImagesStore()
const favoritesOnly = ref(false)
const lightboxImage = ref<Image | null>(null)

function refresh(page = 1) {
  store.fetchImages({ favorite: favoritesOnly.value || undefined, page })
}

function goTo(p: number) { refresh(p) }

async function toggleFav(img: Image) {
  await store.updateImage(img.id, { is_favorite: !img.is_favorite })
}

watch(favoritesOnly, () => refresh())
onMounted(() => refresh())
</script>
