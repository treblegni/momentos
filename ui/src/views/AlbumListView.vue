<template>
  <AppLayout>
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-xl font-semibold text-gray-900">Albums</h2>
      <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg px-4 py-2" @click="showCreate = true">
        New album
      </button>
    </div>

    <div v-if="albums.loading" class="text-center py-12 text-gray-400">Loading…</div>
    <div v-else-if="!albums.albums.length" class="text-center py-12 text-gray-400">No albums yet.</div>
    <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
      <RouterLink
        v-for="album in albums.albums"
        :key="album.id"
        :to="`/albums/${album.id}`"
        class="block rounded-xl overflow-hidden border border-gray-200 bg-white hover:shadow-md transition-shadow"
      >
        <div class="aspect-video bg-gray-100">
          <img v-if="album.cover_image" :src="album.cover_image.thumbnail_url" class="w-full h-full object-cover" />
          <div v-else class="w-full h-full flex items-center justify-center text-gray-300">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M13.5 12h.008v.008H13.5V12zm0 0H6.75m6.75 0H18" /></svg>
          </div>
        </div>
        <div class="p-3">
          <p class="font-medium text-gray-900 text-sm truncate">{{ album.name }}</p>
          <p class="text-xs text-gray-500 mt-0.5">{{ album.images_count }} photo{{ album.images_count !== 1 ? 's' : '' }}</p>
        </div>
      </RouterLink>
    </div>

    <!-- Create album modal -->
    <div v-if="showCreate" class="fixed inset-0 z-40 bg-black/50 flex items-center justify-center px-4" @click.self="showCreate = false">
      <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-xl">
        <h3 class="text-lg font-semibold mb-4">New album</h3>
        <input v-model="newName" type="text" placeholder="Album name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-2" />
        <textarea v-model="newDesc" placeholder="Description (optional)" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none" />
        <div class="flex gap-2 mt-4">
          <button class="flex-1 border border-gray-300 rounded-lg py-2 text-sm" @click="showCreate = false">Cancel</button>
          <button class="flex-1 bg-indigo-600 text-white rounded-lg py-2 text-sm font-medium" @click="create">Create</button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppLayout from '@/components/AppLayout.vue'
import { useAlbumsStore } from '@/stores/albums'

const albums = useAlbumsStore()
const showCreate = ref(false)
const newName = ref('')
const newDesc = ref('')

async function create() {
  if (!newName.value.trim()) return
  await albums.createAlbum({ name: newName.value.trim(), description: newDesc.value.trim() || undefined })
  newName.value = ''
  newDesc.value = ''
  showCreate.value = false
}

onMounted(() => albums.fetchAlbums())
</script>
