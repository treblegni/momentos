<template>
  <AppLayout>
    <div class="mb-6">
      <h2 class="text-xl font-semibold text-gray-900 mb-4">Search</h2>
      <input
        v-model="query"
        type="search"
        placeholder="Search by filename, description, or EXIF data…"
        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
      />
    </div>

    <div v-if="store.loading" class="text-center py-12 text-gray-400">Searching…</div>
    <div v-else-if="query && !store.images.length" class="text-center py-12 text-gray-400">No results for "{{ query }}"</div>
    <div v-else-if="!query" class="text-center py-12 text-gray-400">Start typing to search your photos</div>
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
      <ImageCard
        v-for="img in store.images"
        :key="img.id"
        :image="img"
        @preview="lightboxImage = $event"
        @toggle-favorite="toggleFav"
      />
    </div>

    <Lightbox :image="lightboxImage" @close="lightboxImage = null" />
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import ImageCard from '@/components/ImageCard.vue'
import Lightbox from '@/components/Lightbox.vue'
import { useImagesStore, type Image } from '@/stores/images'

const store = useImagesStore()
const query = ref('')
const lightboxImage = ref<Image | null>(null)

let debounce: ReturnType<typeof setTimeout>
watch(query, (val) => {
  clearTimeout(debounce)
  if (!val.trim()) { store.images = []; return }
  debounce = setTimeout(() => store.fetchImages({ search: val.trim() }), 300)
})

async function toggleFav(img: Image) {
  await store.updateImage(img.id, { is_favorite: !img.is_favorite })
}
</script>
