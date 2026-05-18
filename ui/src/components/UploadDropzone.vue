<template>
  <div
    class="border-2 border-dashed rounded-xl p-8 text-center transition-colors"
    :class="dragging ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300 bg-white hover:border-gray-400'"
    @dragover.prevent="dragging = true"
    @dragleave="dragging = false"
    @drop.prevent="onDrop"
  >
    <input ref="fileInput" type="file" multiple accept="image/*" class="hidden" @change="onFiles" />
    <div v-if="!uploading">
      <p class="text-gray-500 text-sm">Drag photos here or <button class="text-indigo-600 hover:underline" @click="fileInput?.click()">browse</button></p>
    </div>
    <div v-else class="space-y-2">
      <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
        <div class="h-full bg-indigo-500 transition-all" :style="{ width: `${progress}%` }" />
      </div>
      <p class="text-sm text-gray-500">Uploading… {{ progress }}%</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useImagesStore } from '@/stores/images'

const emit = defineEmits<{ uploaded: [] }>()
const images = useImagesStore()
const fileInput = ref<HTMLInputElement | null>(null)
const dragging = ref(false)
const uploading = ref(false)
const progress = ref(0)

async function upload(files: File[]) {
  uploading.value = true
  progress.value = 0
  try {
    await images.uploadImages(files, (pct) => { progress.value = pct })
    emit('uploaded')
  } finally {
    uploading.value = false
  }
}

function onDrop(e: DragEvent) {
  dragging.value = false
  const files = Array.from(e.dataTransfer?.files ?? []).filter((f) => f.type.startsWith('image/'))
  if (files.length) upload(files)
}

function onFiles(e: Event) {
  const files = Array.from((e.target as HTMLInputElement).files ?? [])
  if (files.length) upload(files)
}
</script>
