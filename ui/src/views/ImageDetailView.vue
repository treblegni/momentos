<template>
  <AppLayout>
    <div v-if="loading" class="text-center py-12 text-gray-400">Loading…</div>
    <template v-else-if="image">
      <div class="flex items-center gap-3 mb-6">
        <button class="text-gray-400 hover:text-gray-600" @click="router.back()">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>
        <h2 class="text-xl font-semibold text-gray-900 truncate">{{ image.original_filename }}</h2>
      </div>

      <div class="grid lg:grid-cols-2 gap-8">
        <div>
          <img :src="image.url" :alt="image.original_filename" class="w-full rounded-xl object-contain max-h-[60vh] bg-gray-100" />
          <div class="flex gap-3 mt-4">
            <button
              class="flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-lg border"
              :class="image.is_favorite ? 'border-red-300 text-red-600 bg-red-50' : 'border-gray-300 text-gray-600'"
              @click="toggleFav"
            >
              <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-2.046C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.674a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" /></svg>
              {{ image.is_favorite ? 'Favorited' : 'Favorite' }}
            </button>
            <button class="flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-lg border border-gray-300 text-gray-600" @click="share">
              Share link
            </button>
            <button class="flex items-center gap-1.5 text-sm px-3 py-1.5 rounded-lg border border-red-300 text-red-600 ml-auto" @click="remove">
              Delete
            </button>
          </div>
          <p v-if="shareLink" class="mt-3 text-sm text-gray-600 break-all bg-gray-50 rounded-lg p-3">{{ shareLink }}</p>
        </div>

        <div class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea
              v-model="description"
              rows="3"
              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"
              placeholder="Add a description…"
            />
            <button class="mt-2 text-sm bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700" @click="saveDescription">Save</button>
          </div>

          <div>
            <h3 class="text-sm font-medium text-gray-700 mb-2">Details</h3>
            <dl class="text-sm space-y-1">
              <div class="flex gap-2"><dt class="text-gray-500 w-32">File</dt><dd class="text-gray-900 truncate">{{ image.original_filename }}</dd></div>
              <div class="flex gap-2"><dt class="text-gray-500 w-32">Size</dt><dd class="text-gray-900">{{ formatSize(image.size_bytes) }}</dd></div>
              <div v-if="image.width" class="flex gap-2"><dt class="text-gray-500 w-32">Dimensions</dt><dd class="text-gray-900">{{ image.width }} × {{ image.height }}</dd></div>
              <div class="flex gap-2"><dt class="text-gray-500 w-32">Uploaded</dt><dd class="text-gray-900">{{ formatDate(image.created_at) }}</dd></div>
            </dl>
          </div>

          <div v-if="image.exif_data && Object.keys(image.exif_data).length">
            <h3 class="text-sm font-medium text-gray-700 mb-2">EXIF metadata</h3>
            <dl class="text-sm space-y-1">
              <div v-for="(val, key) in image.exif_data" :key="key" class="flex gap-2">
                <dt class="text-gray-500 w-32 shrink-0">{{ key }}</dt>
                <dd class="text-gray-900 truncate">{{ val }}</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </template>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppLayout from '@/components/AppLayout.vue'
import { api } from '@/api/client'
import { useImagesStore, type Image } from '@/stores/images'

const route = useRoute()
const router = useRouter()
const imagesStore = useImagesStore()
const image = ref<Image | null>(null)
const loading = ref(true)
const description = ref('')
const shareLink = ref('')

async function load() {
  loading.value = true
  try {
    image.value = await api.get<Image>(`/api/images/${route.params.id}`)
    description.value = image.value.description ?? ''
  } finally {
    loading.value = false
  }
}

async function toggleFav() {
  if (!image.value) return
  image.value = await imagesStore.updateImage(image.value.id, { is_favorite: !image.value.is_favorite })
}

async function saveDescription() {
  if (!image.value) return
  image.value = await imagesStore.updateImage(image.value.id, { description: description.value })
}

async function share() {
  if (!image.value) return
  const result = await api.post<{ url: string }>('/api/shares', { shareable_type: 'image', shareable_id: image.value.id })
  shareLink.value = result.url
}

async function remove() {
  if (!image.value || !confirm('Delete this photo permanently?')) return
  await imagesStore.deleteImage(image.value.id)
  router.push('/gallery')
}

function formatSize(bytes: number) {
  if (bytes < 1024) return `${bytes} B`
  if (bytes < 1048576) return `${(bytes / 1024).toFixed(1)} KB`
  return `${(bytes / 1048576).toFixed(1)} MB`
}

function formatDate(str: string) {
  return new Date(str).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' })
}

onMounted(load)
</script>
